<?php
session_start();

require_once 'db.php';
require_once 'midtrans_config.php';
header('Content-Type: application/json');

// Parsing input request body (jika JSON)
$input = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
    } else {
        $input = $_POST;
    }
}

$action = $_GET['action'] ?? $input['action'] ?? '';

// Helper untuk format rupiah (untuk keperluan log)
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Helper memastikan kolom `gambar` ada di tabel `products` (Tahap 5)
function ensureProductImageColumn($pdo) {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'gambar'");
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE products ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER pilihan_warna");
        }
    } catch (Exception $e) {
        // Abaikan jika tidak ada izin DDL; migrasi SQL tetap disediakan terpisah
    }
}

// Helper validasi & simpan upload gambar produk ke uploads/products/ (JPG/JPEG/PNG/WEBP, maks 2MB)
function handleProductImageUpload($fieldName = 'gambar') {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new Exception('Ukuran file gambar terlalu besar! Maksimal ukuran gambar adalah 2 MB.');
            case UPLOAD_ERR_PARTIAL:
                throw new Exception('Proses upload gambar terputus. Silakan coba lagi.');
            default:
                throw new Exception('Gagal mengunggah file gambar produk (kode error: ' . $file['error'] . ').');
        }
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if ((int)$file['size'] <= 0 || (int)$file['size'] > $maxBytes) {
        throw new Exception('Ukuran gambar produk melebihi batas maksimal 2 MB!');
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    $origExt = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($origExt, $allowedExts, true)) {
        throw new Exception('Format gambar tidak didukung! Gunakan format JPG, JPEG, PNG, atau WEBP.');
    }

    $tmpPath = $file['tmp_name'];
    if (!is_uploaded_file($tmpPath)) {
        throw new Exception('File upload tidak valid.');
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $detectedMime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detectedMime = (string)finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
        }
    }
    if (empty($detectedMime) && function_exists('mime_content_type')) {
        $detectedMime = (string)mime_content_type($tmpPath);
    }
    if (!isset($allowedMimes[$detectedMime])) {
        throw new Exception('Tipe file bukan gambar yang valid! Hanya file JPG, JPEG, PNG, dan WEBP yang diizinkan.');
    }

    if (@getimagesize($tmpPath) === false) {
        throw new Exception('File gambar rusak atau tidak dapat dibaca sebagai gambar.');
    }

    $uploadDir = __DIR__ . '/uploads/products';
    if (!is_dir($uploadDir)) {
        if (!@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new Exception('Gagal membuat folder uploads/products/. Periksa izin direktori server.');
        }
    }

    $safeExt = $origExt === 'jpeg' ? 'jpg' : $allowedMimes[$detectedMime];
    $randomSuffix = function_exists('random_bytes') ? bin2hex(random_bytes(4)) : substr(md5(uniqid('', true)), 0, 8);
    $fileName = 'prod_' . date('YmdHis') . '_' . $randomSuffix . '.' . $safeExt;
    $destPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        throw new Exception('Gagal menyimpan file gambar ke folder uploads/products/.');
    }

    return 'uploads/products/' . $fileName;
}

// Helper hapus file gambar lama secara aman (khusus file di uploads/products/)
function deleteOldProductImage($relativePath) {
    if (empty($relativePath) || !is_string($relativePath)) return;
    $normalized = str_replace('\\', '/', trim($relativePath));
    if (strpos($normalized, 'uploads/products/') !== 0 || strpos($normalized, '..') !== false) {
        return;
    }
    $baseDir = realpath(__DIR__ . '/uploads/products');
    $fullPath = realpath(__DIR__ . '/' . $normalized);
    if ($baseDir && $fullPath && strpos($fullPath, $baseDir) === 0 && is_file($fullPath)) {
        @unlink($fullPath);
    }
}

// Helper menghitung faktor konversi satuan terhadap satuan utama produk
function parseConversionFactor($product, $itemSatuan) {
    $factor = 1.0;
    if ($itemSatuan !== $product['satuan'] && !empty($product['konversi'])) {
        if (preg_match('/1\s+\S+\s*=\s*(\d+(?:\.\d+)?)\s+\S+/i', $product['konversi'], $m)) {
            $parsedFactor = (float)$m[1];
            if ($parsedFactor > 0) {
                $factor = $parsedFactor;
            }
        }
    }
    return $factor;
}

// Helper menghitung ulang kas_akhir_sistem (dan selisih jika sudah ditutup) untuk sebuah shift
function recalculateShiftCash($pdo, $shiftId) {
    if (empty($shiftId)) return;
    $stmtSum = $pdo->prepare("
        SELECT COALESCE(SUM(total), 0)
        FROM transactions
        WHERE shift_id = ? AND status_transaksi = 'selesai' AND metode_pembayaran = 'Tunai'
    ");
    $stmtSum->execute([$shiftId]);
    $totalTunai = (float)$stmtSum->fetchColumn();

    $stmtUpd = $pdo->prepare("
        UPDATE kasir_shifts
        SET kas_akhir_sistem = kas_awal + ?,
            selisih = CASE WHEN kas_akhir_fisik IS NOT NULL THEN kas_akhir_fisik - (kas_awal + ?) ELSE NULL END
        WHERE id = ?
    ");
    $stmtUpd->execute([$totalTunai, $totalTunai, $shiftId]);
}

// Helper untuk mengambil state global terbaru
function getGlobalState($pdo) {
    // 1. Get Harga Grosir Bertingkat (dikelompokkan per produk_id)
    $grosirMap = [];
    try {
        $stmtGrosir = $pdo->query("SELECT id, produk_id, min_qty, harga_satuan FROM harga_grosir ORDER BY produk_id ASC, min_qty ASC");
        foreach ($stmtGrosir->fetchAll(PDO::FETCH_ASSOC) as $g) {
            $pid = (int)$g['produk_id'];
            if (!isset($grosirMap[$pid])) {
                $grosirMap[$pid] = [];
            }
            $grosirMap[$pid][] = [
                'id' => (int)$g['id'],
                'produk_id' => $pid,
                'min_qty' => (float)$g['min_qty'],
                'harga_satuan' => (float)$g['harga_satuan']
            ];
        }
    } catch (Exception $e) {
        $grosirMap = [];
    }

    // 2. Get Products
    $stmtProd = $pdo->query("SELECT * FROM products ORDER BY id ASC");
    $products = $stmtProd->fetchAll();

    // Map tipe data agar numerik (supaya JS membaca sebagai angka)
    foreach ($products as &$p) {
        $p['id'] = (int)$p['id'];
        $p['kategori'] = trim($p['kategori'] ?? '');
        $p['harga'] = (int)$p['harga'];
        $p['harga_modal'] = isset($p['harga_modal']) ? (float)$p['harga_modal'] : 0.0;
        $p['stok'] = (float)$p['stok'];
        $p['minStok'] = (float)$p['min_stok']; // mapping min_stok ke minStok (mendukung desimal)
        $p['gambar'] = !empty($p['gambar']) ? $p['gambar'] : null;
        $p['grosir'] = $grosirMap[$p['id']] ?? [];
        unset($p['min_stok']);
    }

    // 3. Get Jurnal
    $stmtJurnal = $pdo->query("SELECT id, jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc` FROM jurnal ORDER BY tanggal ASC, id ASC");
    $jurnal = $stmtJurnal->fetchAll();
    foreach ($jurnal as &$j) {
        $j['id'] = (int)$j['id'];
        $j['transaction_id'] = $j['transaction_id'] !== null ? (int)$j['transaction_id'] : null;
        $j['d'] = (int)$j['d'];
        $j['k'] = (int)$j['k'];
    }

    // 4. Get Logs
    $stmtLogs = $pdo->query("SELECT waktu, user, aksi, tipe FROM activity_logs ORDER BY waktu ASC, id ASC");
    $logs = $stmtLogs->fetchAll();
    foreach ($logs as &$l) {
        // Format waktu agar sesuai tampilan "YYYY-MM-DD HH:MM"
        $l['waktu'] = date('Y-m-d H:i', strtotime($l['waktu']));
    }

    // 5. Get Suppliers
    $suppliers = [];
    try {
        $stmtSupplier = $pdo->query("SELECT * FROM suppliers ORDER BY nama_supplier ASC");
        $suppliers = $stmtSupplier->fetchAll(PDO::FETCH_ASSOC);
        foreach ($suppliers as &$s) {
            $s['id'] = (int)$s['id'];
        }
    } catch (Exception $e) {
        $suppliers = [];
    }

    // 6. Get Users (Hanya untuk Owner & Admin)
    $users = [];
    if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['owner', 'admin'])) {
        $stmtUsers = $pdo->query("SELECT id, username, nama, role, created_at FROM users ORDER BY id ASC");
        $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
        foreach ($users as &$u) {
            $u['id'] = (int)$u['id'];
            $u['created_at'] = date('Y-m-d H:i', strtotime($u['created_at']));
        }
    }

    // 7. Get Transactions + Items (100 transaksi terakhir untuk riwayat & Void/Retur)
    $transactions = [];
    try {
        $stmtTx = $pdo->query("
            SELECT t.*, u.nama AS kasir_nama
            FROM transactions t
            LEFT JOIN users u ON u.id = t.user_id
            ORDER BY t.id DESC
            LIMIT 100
        ");
        $transactions = $stmtTx->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($transactions)) {
            $txIds = array_map(function($row) { return (int)$row['id']; }, $transactions);
            $placeholders = implode(',', array_fill(0, count($txIds), '?'));
            $stmtItems = $pdo->prepare("
                SELECT ti.*, p.nama AS produk_nama
                FROM transaction_items ti
                LEFT JOIN products p ON p.id = ti.product_id
                WHERE ti.transaction_id IN ($placeholders)
                ORDER BY ti.id ASC
            ");
            $stmtItems->execute($txIds);
            $itemsByTx = [];
            foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $it) {
                $tid = (int)$it['transaction_id'];
                if (!isset($itemsByTx[$tid])) $itemsByTx[$tid] = [];
                $qtyVal = (float)$it['qty'];
                $qtyDiambilVal = isset($it['qty_diambil']) ? (float)$it['qty_diambil'] : $qtyVal;
                $sisaTitipanVal = max(0, round($qtyVal - $qtyDiambilVal, 2));
                $itemsByTx[$tid][] = [
                    'id' => (int)$it['id'],
                    'product_id' => (int)$it['product_id'],
                    'nama' => !empty($it['catatan_varian'])
                        ? ($it['produk_nama'] . ' [Warna: ' . $it['catatan_varian'] . ']')
                        : ($it['produk_nama'] ?? ('Produk #' . $it['product_id'])),
                    'qty' => $qtyVal,
                    'qty_diambil' => $qtyDiambilVal,
                    'sisa_titipan' => $sisaTitipanVal,
                    'harga' => (int)$it['harga'],
                    'diskon_item' => isset($it['diskon_item']) ? (float)$it['diskon_item'] : 0.0,
                    'satuan' => $it['satuan'],
                    'varian' => $it['catatan_varian'] ?? null
                ];
            }

            // Ambil riwayat batch pengiriman bertahap (titip material) per transaksi
            $pengirimanByTx = [];
            try {
                $stmtPeng = $pdo->prepare("
                    SELECT pt.*, u.nama AS petugas_nama
                    FROM pengiriman_titipan pt
                    LEFT JOIN users u ON u.id = pt.user_id
                    WHERE pt.transaction_id IN ($placeholders)
                    ORDER BY pt.id ASC
                ");
                $stmtPeng->execute($txIds);
                $pengRows = $stmtPeng->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($pengRows)) {
                    $pengIds = array_map(function($r) { return (int)$r['id']; }, $pengRows);
                    $pengPlaceholders = implode(',', array_fill(0, count($pengIds), '?'));
                    $stmtPengItems = $pdo->prepare("
                        SELECT pti.*, p.nama AS produk_nama, ti.catatan_varian
                        FROM pengiriman_titipan_items pti
                        LEFT JOIN products p ON p.id = pti.product_id
                        LEFT JOIN transaction_items ti ON ti.id = pti.transaction_item_id
                        WHERE pti.pengiriman_id IN ($pengPlaceholders)
                        ORDER BY pti.id ASC
                    ");
                    $stmtPengItems->execute($pengIds);
                    $pengItemsMap = [];
                    foreach ($stmtPengItems->fetchAll(PDO::FETCH_ASSOC) as $pi) {
                        $pid = (int)$pi['pengiriman_id'];
                        if (!isset($pengItemsMap[$pid])) $pengItemsMap[$pid] = [];
                        $pengItemsMap[$pid][] = [
                            'id' => (int)$pi['id'],
                            'transaction_item_id' => (int)$pi['transaction_item_id'],
                            'product_id' => (int)$pi['product_id'],
                            'nama' => !empty($pi['catatan_varian'])
                                ? ($pi['produk_nama'] . ' [Warna: ' . $pi['catatan_varian'] . ']')
                                : ($pi['produk_nama'] ?? ('Produk #' . $pi['product_id'])),
                            'qty_kirim' => (float)$pi['qty_kirim'],
                            'satuan' => $pi['satuan']
                        ];
                    }

                    foreach ($pengRows as $pr) {
                        $tid = (int)$pr['transaction_id'];
                        $pid = (int)$pr['id'];
                        if (!isset($pengirimanByTx[$tid])) $pengirimanByTx[$tid] = [];
                        $pengirimanByTx[$tid][] = [
                            'id' => $pid,
                            'transaction_id' => $tid,
                            'no_surat_jalan' => $pr['no_surat_jalan'],
                            'tanggal_kirim' => date('d/m/Y H:i', strtotime($pr['tanggal_kirim'])),
                            'penerima' => $pr['penerima'],
                            'supir_kendaraan' => $pr['supir_kendaraan'] ?? '',
                            'alamat_tujuan' => $pr['alamat_tujuan'] ?? '',
                            'catatan' => $pr['catatan'] ?? '',
                            'petugas_nama' => $pr['petugas_nama'] ?? 'Sistem',
                            'items' => $pengItemsMap[$pid] ?? []
                        ];
                    }
                }
            } catch (Exception $e) {
                $pengirimanByTx = [];
            }

            foreach ($transactions as &$t) {
                $tid = (int)$t['id'];
                $t['id'] = $tid;
                $t['shift_id'] = isset($t['shift_id']) && $t['shift_id'] !== null ? (int)$t['shift_id'] : null;
                $t['user_id'] = isset($t['user_id']) && $t['user_id'] !== null ? (int)$t['user_id'] : null;
                $t['jenis_order'] = $t['jenis_order'] ?? 'offline_pos';
                $t['no_hp_pembeli'] = !empty($t['no_hp_pembeli']) ? $t['no_hp_pembeli'] : ($t['no_hp'] ?? '');
                $t['alamat_pengiriman'] = !empty($t['alamat_pengiriman']) ? $t['alamat_pengiriman'] : ($t['alamat_kirim'] ?? '');
                $t['metode_pengambilan'] = $t['metode_pengambilan'] ?? 'ambil_toko';
                $t['subtotal'] = (int)$t['subtotal'];
                $t['diskon_nota'] = isset($t['diskon_nota']) ? (float)$t['diskon_nota'] : 0.0;
                $t['tax'] = (int)$t['tax'];
                $t['total'] = (int)$t['total'];
                $t['bayar'] = (int)$t['bayar'];
                $t['kembalian'] = (int)$t['kembalian'];
                $t['status_transaksi'] = $t['status_transaksi'] ?? 'selesai';
                $t['status_pengiriman'] = $t['status_pengiriman'] ?? 'selesai';
                $t['status_pesanan'] = $t['status_pesanan'] ?? 'selesai';
                $t['payment_status'] = $t['payment_status'] ?? 'paid';
                $t['snap_token'] = $t['snap_token'] ?? null;
                $t['midtrans_transaction_id'] = $t['midtrans_transaction_id'] ?? null;
                $t['catatan_pembeli'] = $t['catatan_pembeli'] ?? '';
                $t['catatan_void'] = $t['catatan_void'] ?? null;
                $t['kasir_nama'] = $t['kasir_nama'] ?? ($t['jenis_order'] === 'online_customer' ? 'Online Store' : 'Sistem');
                $t['tanggal'] = date('d/m/Y H:i', strtotime($t['created_at']));
                $t['items'] = $itemsByTx[$tid] ?? [];
                $t['pengiriman'] = $pengirimanByTx[$tid] ?? [];
            }
        }
    } catch (Exception $e) {
        $transactions = [];
    }

    // 8. Get Active Shift & Shift History
    $activeShift = null;
    $shifts = [];
    try {
        $currentUserId = $_SESSION['user_id'] ?? null;
        $currentRole = $_SESSION['role'] ?? '';

        if ($currentUserId) {
            $stmtActive = $pdo->prepare("
                SELECT ks.*, u.nama AS kasir_nama
                FROM kasir_shifts ks
                LEFT JOIN users u ON u.id = ks.user_id
                WHERE ks.user_id = ? AND ks.status = 'buka'
                ORDER BY ks.id DESC
                LIMIT 1
            ");
            $stmtActive->execute([$currentUserId]);
            $rowShift = $stmtActive->fetch(PDO::FETCH_ASSOC);

            if ($rowShift) {
                $sid = (int)$rowShift['id'];
                $stmtStats = $pdo->prepare("
                    SELECT
                        COUNT(*) AS total_transaksi,
                        COALESCE(SUM(CASE WHEN metode_pembayaran = 'Tunai' THEN total ELSE 0 END), 0) AS total_tunai,
                        COALESCE(SUM(CASE WHEN metode_pembayaran != 'Tunai' THEN total ELSE 0 END), 0) AS total_non_tunai
                    FROM transactions
                    WHERE shift_id = ? AND status_transaksi = 'selesai'
                ");
                $stmtStats->execute([$sid]);
                $stats = $stmtStats->fetch(PDO::FETCH_ASSOC);

                $kasAwal = (float)$rowShift['kas_awal'];
                $totalTunai = (float)($stats['total_tunai'] ?? 0);
                $totalNonTunai = (float)($stats['total_non_tunai'] ?? 0);

                $activeShift = [
                    'id' => $sid,
                    'user_id' => (int)$rowShift['user_id'],
                    'kasir_nama' => $rowShift['kasir_nama'] ?? ($_SESSION['nama'] ?? 'Kasir'),
                    'waktu_buka' => date('d/m/Y H:i', strtotime($rowShift['waktu_buka'])),
                    'kas_awal' => $kasAwal,
                    'total_transaksi' => (int)($stats['total_transaksi'] ?? 0),
                    'total_tunai' => $totalTunai,
                    'total_non_tunai' => $totalNonTunai,
                    'kas_akhir_sistem' => $kasAwal + $totalTunai,
                    'status' => $rowShift['status']
                ];
            }
        }

        if (in_array($currentRole, ['owner', 'admin'])) {
            $stmtShifts = $pdo->query("
                SELECT ks.*, u.nama AS kasir_nama
                FROM kasir_shifts ks
                LEFT JOIN users u ON u.id = ks.user_id
                ORDER BY ks.id DESC
                LIMIT 50
            ");
            $shiftRows = $stmtShifts->fetchAll(PDO::FETCH_ASSOC);
        } elseif ($currentUserId) {
            $stmtShifts = $pdo->prepare("
                SELECT ks.*, u.nama AS kasir_nama
                FROM kasir_shifts ks
                LEFT JOIN users u ON u.id = ks.user_id
                WHERE ks.user_id = ?
                ORDER BY ks.id DESC
                LIMIT 30
            ");
            $stmtShifts->execute([$currentUserId]);
            $shiftRows = $stmtShifts->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $shiftRows = [];
        }

        foreach ($shiftRows as $sr) {
            $shifts[] = [
                'id' => (int)$sr['id'],
                'user_id' => (int)$sr['user_id'],
                'kasir_nama' => $sr['kasir_nama'] ?? 'Kasir',
                'waktu_buka' => date('d/m/Y H:i', strtotime($sr['waktu_buka'])),
                'waktu_tutup' => $sr['waktu_tutup'] ? date('d/m/Y H:i', strtotime($sr['waktu_tutup'])) : null,
                'kas_awal' => (float)$sr['kas_awal'],
                'kas_akhir_sistem' => (float)$sr['kas_akhir_sistem'],
                'kas_akhir_fisik' => $sr['kas_akhir_fisik'] !== null ? (float)$sr['kas_akhir_fisik'] : null,
                'selisih' => $sr['selisih'] !== null ? (float)$sr['selisih'] : null,
                'status' => $sr['status']
            ];
        }
    } catch (Exception $e) {
        $activeShift = null;
        $shifts = [];
    }

    // Hitung jumlah pesanan online yang menunggu konfirmasi (untuk badge notifikasi sidebar)
    $pendingOnlineCount = 0;
    $onlineOrders = [];
    foreach ($transactions as $txRow) {
        if (($txRow['jenis_order'] ?? 'offline_pos') === 'online_customer') {
            $onlineOrders[] = $txRow;
            if (($txRow['status_pesanan'] ?? '') === 'menunggu_konfirmasi') {
                $pendingOnlineCount++;
            }
        }
    }

    return [
        'products' => $products,
        'jurnal' => $jurnal,
        'logs' => $logs,
        'suppliers' => $suppliers,
        'users' => $users,
        'transactions' => $transactions,
        'online_orders' => $onlineOrders,
        'pending_online_count' => $pendingOnlineCount,
        'active_shift' => $activeShift,
        'shifts' => $shifts
    ];
}

// Helper normalisasi nomor HP (hanya digit, format 62 / 08 konsisten untuk pencarian)
function normalizePhoneDigits($phone) {
    $digits = preg_replace('/[^0-9]/', '', (string)$phone);
    if (strpos($digits, '62') === 0) {
        $digits = '0' . substr($digits, 2);
    }
    return $digits;
}

// Helper ambil daftar pesanan online lengkap beserta itemnya
function fetchOnlineOrders($pdo) {
    $stmt = $pdo->query("
        SELECT t.*, u.nama AS kasir_nama
        FROM transactions t
        LEFT JOIN users u ON u.id = t.user_id
        WHERE t.jenis_order = 'online_customer'
        ORDER BY FIELD(t.status_pesanan, 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan') ASC, t.id DESC
        LIMIT 100
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($orders)) return [];

    $ids = array_map(function($r) { return (int)$r['id']; }, $orders);
    $ph = implode(',', array_fill(0, count($ids), '?'));
    $stmtIt = $pdo->prepare("
        SELECT ti.*, p.nama AS produk_nama
        FROM transaction_items ti
        LEFT JOIN products p ON p.id = ti.product_id
        WHERE ti.transaction_id IN ($ph)
        ORDER BY ti.id ASC
    ");
    $stmtIt->execute($ids);
    $itemsMap = [];
    foreach ($stmtIt->fetchAll(PDO::FETCH_ASSOC) as $it) {
        $tid = (int)$it['transaction_id'];
        $itemsMap[$tid][] = [
            'id' => (int)$it['id'],
            'product_id' => (int)$it['product_id'],
            'nama' => !empty($it['catatan_varian'])
                ? ($it['produk_nama'] . ' [Warna: ' . $it['catatan_varian'] . ']')
                : ($it['produk_nama'] ?? ('Produk #' . $it['product_id'])),
            'qty' => (float)$it['qty'],
            'qty_diambil' => isset($it['qty_diambil']) ? (float)$it['qty_diambil'] : 0.0,
            'harga' => (int)$it['harga'],
            'satuan' => $it['satuan'],
            'varian' => $it['catatan_varian'] ?? null
        ];
    }

    foreach ($orders as &$o) {
        $tid = (int)$o['id'];
        $o['id'] = $tid;
        $o['subtotal'] = (int)$o['subtotal'];
        $o['tax'] = (int)$o['tax'];
        $o['total'] = (int)$o['total'];
        $o['no_hp_pembeli'] = !empty($o['no_hp_pembeli']) ? $o['no_hp_pembeli'] : ($o['no_hp'] ?? '');
        $o['alamat_pengiriman'] = !empty($o['alamat_pengiriman']) ? $o['alamat_pengiriman'] : ($o['alamat_kirim'] ?? '');
        $o['metode_pengambilan'] = $o['metode_pengambilan'] ?? 'ambil_toko';
        $o['status_pesanan'] = $o['status_pesanan'] ?? 'menunggu_konfirmasi';
        $o['payment_status'] = $o['payment_status'] ?? 'unpaid';
        $o['snap_token'] = $o['snap_token'] ?? null;
        $o['midtrans_transaction_id'] = $o['midtrans_transaction_id'] ?? null;
        $o['catatan_pembeli'] = $o['catatan_pembeli'] ?? '';
        $o['tanggal'] = date('d/m/Y H:i', strtotime($o['created_at']));
        $o['items'] = $itemsMap[$tid] ?? [];
    }
    return $orders;
}

// Helper membangun payload Midtrans Snap yang aman untuk qty desimal & PPN 11%
function buildMidtransSnapPayload($orderNo, $totalVal, $customerName, $customerPhone = '') {
    $grossAmount = max(1, (int)round($totalVal));
    $cleanName = trim((string)$customerName) ?: 'Pelanggan BuildTrust';
    $cleanPhone = trim((string)$customerPhone) ?: '081234567890';
    $itemName = mb_substr("Belanja BuildTrust #{$orderNo}", 0, 50, 'UTF-8');

    return [
        'transaction_details' => [
            'order_id' => $orderNo,
            'gross_amount' => $grossAmount
        ],
        'item_details' => [
            [
                'id' => $orderNo,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => $itemName
            ]
        ],
        'customer_details' => [
            'first_name' => mb_substr($cleanName, 0, 50, 'UTF-8'),
            'phone' => $cleanPhone
        ]
    ];
}

// Helper sinkronisasi status Midtrans ke tabel transactions, products, dan jurnal double-entry
function applyMidtransPaymentStatus($pdo, $tx, $midStatus, $midTxId = null, $fraudStatus = 'accept') {
    $txId = (int)$tx['id'];
    $notaNo = $tx['nota_no'];
    $curPayStatus = $tx['payment_status'] ?? 'pending';
    $newPayStatus = $curPayStatus;

    $isSettled = ($midStatus === 'settlement') || ($midStatus === 'capture' && $fraudStatus === 'accept');
    $isFailedOrExpired = in_array($midStatus, ['expire', 'cancel', 'deny'], true);

    if ($isSettled) {
        $newPayStatus = 'paid';
        $newStatusPesanan = $tx['status_pesanan'] ?? 'selesai';
        if (($tx['jenis_order'] ?? 'offline_pos') === 'online_customer' && $newStatusPesanan === 'menunggu_konfirmasi') {
            $newStatusPesanan = 'diproses';
        }

        $stmtUpd = $pdo->prepare("
            UPDATE transactions
            SET payment_status = 'paid',
                midtrans_transaction_id = COALESCE(?, midtrans_transaction_id),
                bayar = total,
                status_pesanan = ?
            WHERE id = ?
        ");
        $stmtUpd->execute([$midTxId, $newStatusPesanan, $txId]);

        // Catat Jurnal Double-Entry jika belum pernah dicatat untuk transaksi ini
        $stmtCheckJrn = $pdo->prepare("SELECT COUNT(*) FROM jurnal WHERE transaction_id = ?");
        $stmtCheckJrn->execute([$txId]);
        if ((int)$stmtCheckJrn->fetchColumn() === 0) {
            $dateStr = date('Y-m-d');
            $jrnId1 = "JRN-" . rand(1000, 9999);
            $jrnId2 = "JRN-" . rand(1000, 9999);
            $totalVal = (int)$tx['total'];

            $stmtDiscSum = $pdo->prepare("SELECT COALESCE(SUM(diskon_item), 0) FROM transaction_items WHERE transaction_id = ?");
            $stmtDiscSum->execute([$txId]);
            $totalDiskonAll = (int)round((float)$stmtDiscSum->fetchColumn() + (float)($tx['diskon_nota'] ?? 0));

            $stmtJrn = $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $sourceLabel = ($tx['jenis_order'] ?? 'offline_pos') === 'online_customer' ? 'Penjualan Online QRIS' : 'Penjualan Kasir QRIS';
            $descSales = "{$sourceLabel} Midtrans [Pelanggan: {$tx['pelanggan']}] - #{$notaNo}";

            $stmtJrn->execute([$jrnId1, $txId, $dateStr, '111', 'Kas Toko', $totalVal, 0, $descSales]);
            if ($totalDiskonAll > 0) {
                $stmtJrn->execute([$jrnId1, $txId, $dateStr, '412', 'Potongan / Diskon Penjualan', $totalDiskonAll, 0, "Diskon Item & Nota - #{$notaNo}"]);
                $stmtJrn->execute([$jrnId1, $txId, $dateStr, '411', 'Pendapatan Penjualan', 0, $totalVal + $totalDiskonAll, $descSales]);
            } else {
                $stmtJrn->execute([$jrnId1, $txId, $dateStr, '411', 'Pendapatan Penjualan', 0, $totalVal, $descSales]);
            }

            // Hitung HPP Aktual berdasarkan products.harga_modal & konversi satuan
            $stmtItems = $pdo->prepare("
                SELECT ti.qty, ti.satuan, p.satuan AS satuan_utama, p.konversi, COALESCE(p.harga_modal, 0) AS harga_modal
                FROM transaction_items ti
                LEFT JOIN products p ON p.id = ti.product_id
                WHERE ti.transaction_id = ?
            ");
            $stmtItems->execute([$txId]);
            $totalHppFloat = 0.0;
            foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $itRow) {
                $conv = parseConversionFactor(['satuan' => $itRow['satuan_utama'] ?? $itRow['satuan'], 'konversi' => $itRow['konversi'] ?? ''], $itRow['satuan']);
                $totalHppFloat += ((float)$itRow['harga_modal']) * ((float)$itRow['qty'] / $conv);
            }
            $totalHpp = (int)round($totalHppFloat);
            if ($totalHpp > 0) {
                $descHpp = "Pelepasan HPP Material (QRIS Midtrans) - #{$notaNo}";
                $stmtJrn->execute([$jrnId2, $txId, $dateStr, '511', 'HPP (Beban Pokok Penjualan)', $totalHpp, 0, $descHpp]);
                $stmtJrn->execute([$jrnId2, $txId, $dateStr, '113', 'Persediaan Barang', 0, $totalHpp, $descHpp]);
            }

            $actor = $_SESSION['nama'] ?? 'Midtrans Gateway';
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                $actor,
                "Pembayaran QRIS Midtrans LUNAS untuk #{$notaNo} senilai " . formatRupiah($totalVal) . " (Jurnal Penjualan & HPP otomatis tercatat)",
                'sukses'
            ]);
        }
    } elseif ($isFailedOrExpired) {
        $newPayStatus = ($midStatus === 'expire') ? 'expired' : 'failed';

        // Kembalikan stok jika transaksi belum di-void/dibatalkan sebelumnya
        if (($tx['status_transaksi'] ?? 'selesai') === 'selesai') {
            $stmtItems = $pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = ?");
            $stmtItems->execute([$txId]);
            $stmtProdLock = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
            $stmtRestore = $pdo->prepare("UPDATE products SET stok = ROUND(stok + ?, 2) WHERE id = ?");

            foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $it) {
                $stmtProdLock->execute([(int)$it['product_id']]);
                $prod = $stmtProdLock->fetch();
                if ($prod) {
                    $conv = parseConversionFactor($prod, $it['satuan']);
                    $qtyBack = max(0.01, round((float)$it['qty'] / $conv, 2));
                    $stmtRestore->execute([$qtyBack, (int)$prod['id']]);
                }
            }

            $stmtUpd = $pdo->prepare("
                UPDATE transactions
                SET payment_status = ?,
                    midtrans_transaction_id = COALESCE(?, midtrans_transaction_id),
                    status_transaksi = 'void',
                    status_pesanan = 'dibatalkan',
                    catatan_void = ?
                WHERE id = ?
            ");
            $stmtUpd->execute([$newPayStatus, $midTxId, "Pembayaran QRIS Midtrans {$midStatus}", $txId]);

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                'Midtrans Gateway',
                "Pembayaran QRIS Midtrans untuk #{$notaNo} berstatus {$midStatus} — stok material otomatis dikembalikan",
                'warning'
            ]);
        } else {
            $stmtUpd = $pdo->prepare("UPDATE transactions SET payment_status = ?, midtrans_transaction_id = COALESCE(?, midtrans_transaction_id) WHERE id = ?");
            $stmtUpd->execute([$newPayStatus, $midTxId, $txId]);
        }
    } else {
        $newPayStatus = 'pending';
        if ($midTxId) {
            $stmtUpd = $pdo->prepare("UPDATE transactions SET midtrans_transaction_id = COALESCE(?, midtrans_transaction_id) WHERE id = ?");
            $stmtUpd->execute([$midTxId, $txId]);
        }
    }

    return $newPayStatus;
}

try {
    // Middleware Autentikasi & Otorisasi
    $publicActions = [
        'login',
        'logout',
        'get_user',
        'register',
        'get_public_products',
        'create_online_order',
        'track_online_order',
        'check_midtrans_status',
        'midtrans_notification'
    ];
    if (!in_array($action, $publicActions)) {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'not_logged_in'
            ]);
            exit;
        }

        // Otorisasi Peran
        $role = $_SESSION['role'] ?? '';
        $ownerAdminActions = [
            'add_product',
            'update_product',
            'save_harga_grosir',
            'void_transaction',
            'create_supplier',
            'update_supplier',
            'get_users',
            'create_user',
            'update_user',
            'delete_user',
            'clear_logs',
            'reset_jurnal'
        ];
        if (in_array($action, $ownerAdminActions)) {
            if (!in_array($role, ['owner', 'admin'])) {
                throw new Exception('Akses ditolak! Hanya Owner dan Admin yang memiliki hak akses untuk aksi ini.');
            }
        } elseif (in_array($action, ['checkout', 'open_shift'])) {
            if (!in_array($role, ['owner', 'kasir'])) {
                throw new Exception('Hanya Owner atau Kasir yang memiliki akses untuk operasional kasir & shift!');
            }
        } elseif ($action === 'close_shift') {
            if (!in_array($role, ['owner', 'kasir', 'admin'])) {
                throw new Exception('Anda tidak memiliki hak akses untuk menutup shift kasir!');
            }
        }
    }

    switch ($action) {
        case 'register':
            $username = trim($input['username'] ?? '');
            $password = trim($input['password'] ?? '');
            $nama = trim($input['nama'] ?? '');
            $role = trim($input['role'] ?? 'kasir');

            if (empty($username) || empty($password) || empty($nama) || empty($role)) {
                throw new Exception('Semua kolom data registrasi harus diisi!');
            }

            if (!in_array($role, ['admin', 'kasir', 'owner'])) {
                throw new Exception('Peran pengguna tidak valid!');
            }

            // Kunci registrasi publik: hanya role kasir yang diperbolehkan jika bukan sesi Owner/Admin
            $isOwnerOrAdmin = isset($_SESSION['role']) && in_array($_SESSION['role'], ['owner', 'admin']);
            if (!$isOwnerOrAdmin && $role !== 'kasir') {
                throw new Exception('Registrasi publik hanya diizinkan untuk peran Kasir. Akun Owner/Admin hanya dapat dibuat oleh Owner atau Admin.');
            }

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                throw new Exception('Username sudah terdaftar! Gunakan username lain.');
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $pdo->beginTransaction();
            try {
                $stmtInsert = $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
                $stmtInsert->execute([$username, $hashedPassword, $nama, $role]);

                // Catat log
                $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
                $stmtLog->execute([$nama, "Berhasil mendaftar akun baru dengan peran: $role", 'info']);

                $pdo->commit();

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Registrasi berhasil! Silakan masuk.'
                ]);
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
            break;
        case 'login':
            $username = trim($input['username'] ?? '');
            $password = trim($input['password'] ?? '');

            if (empty($username) || empty($password)) {
                throw new Exception('Username dan password harus diisi!');
            }

            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                throw new Exception('Username atau password salah!');
            }

            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            // Catat log
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$user['nama'], "Berhasil masuk ke sistem", 'info']);

            echo json_encode([
                'status' => 'success',
                'message' => 'Login berhasil!',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'nama' => $user['nama'],
                    'role' => $user['role']
                ],
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'logout':
            if (isset($_SESSION['nama'])) {
                $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
                $stmtLog->execute([$_SESSION['nama'], "Keluar dari sistem", 'info']);
            }
            session_unset();
            session_destroy();
            echo json_encode([
                'status' => 'success',
                'message' => 'Logout berhasil!'
            ]);
            break;

        case 'get_user':
            if (isset($_SESSION['user_id'])) {
                echo json_encode([
                    'status' => 'success',
                    'user' => [
                        'id' => $_SESSION['user_id'],
                        'username' => $_SESSION['username'],
                        'nama' => $_SESSION['nama'],
                        'role' => $_SESSION['role']
                    ]
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'not_logged_in'
                ]);
            }
            break;

        case 'get_state':
            echo json_encode([
                'status' => 'success',
                'state' => getGlobalState($pdo)
            ]);
            break;

            case 'create_supplier':
                $data = json_decode(file_get_contents('php://input'), true);
                if (empty($data['kode_supplier']) || empty($data['nama_supplier'])) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Kode dan nama supplier wajib diisi.'
                    ]);
                    break;
                }
                $stmt = $pdo->prepare("
                    INSERT INTO suppliers
                    (kode_supplier, nama_supplier, telepon, email, alamat, status)
                    VALUES (?, ?, ?, ?, ?, 'Aktif')
                ");
                $stmt->execute([
                    $data['kode_supplier'],
                    $data['nama_supplier'],
                    $data['telepon'] ?? '',
                    $data['email'] ?? '',
                    $data['alamat'] ?? ''
                ]);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Supplier berhasil ditambahkan.'
                ]);
                break;

            case 'update_supplier':
                $data = json_decode(file_get_contents('php://input'), true);
                
                if (empty($data['id']) || empty($data['kode_supplier']) || empty($data['nama_supplier'])) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'ID, kode, dan nama supplier wajib diisi.'
                    ]);
                    break;
                }
                
                $stmt = $pdo->prepare("
                    UPDATE suppliers
                    SET kode_supplier = ?, nama_supplier = ?, telepon = ?, email = ?, alamat = ?, status = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $data['kode_supplier'],
                    $data['nama_supplier'],
                    $data['telepon'] ?? '',
                    $data['email'] ?? '',
                    $data['alamat'] ?? '',
                    $data['status'] ?? 'Aktif',
                    $data['id']
                ]);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Supplier berhasil diperbarui.'
                ]);
                break;

        case 'get_users':
            $stmtUsers = $pdo->query("SELECT id, username, nama, role, created_at FROM users ORDER BY id ASC");
            $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
            foreach ($users as &$u) {
                $u['id'] = (int)$u['id'];
                $u['created_at'] = date('Y-m-d H:i', strtotime($u['created_at']));
            }
            echo json_encode([
                'status' => 'success',
                'users' => $users
            ]);
            break;

        case 'create_user':
            $nama = trim($input['nama'] ?? '');
            $username = trim($input['username'] ?? '');
            $password = trim($input['password'] ?? '');
            $newRole = trim($input['role'] ?? 'kasir');

            if (empty($nama) || empty($username) || empty($password)) {
                throw new Exception('Nama lengkap, username, dan password wajib diisi!');
            }

            if (!in_array($newRole, ['admin', 'kasir', 'owner'])) {
                throw new Exception('Role pengguna tidak valid!');
            }

            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmtCheck->execute([$username]);
            if ($stmtCheck->fetchColumn() > 0) {
                throw new Exception('Username sudah digunakan! Pilih username lain.');
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $pdo->beginTransaction();
            $stmtIns = $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
            $stmtIns->execute([$username, $hashedPassword, $nama, $newRole]);

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$_SESSION['nama'], "Menambahkan karyawan baru: {$nama} (@{$username}) dengan role {$newRole}", 'sukses']);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Akun karyawan {$nama} berhasil ditambahkan!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'update_user':
            $userId = (int)($input['id'] ?? 0);
            $nama = trim($input['nama'] ?? '');
            $username = trim($input['username'] ?? '');
            $password = trim($input['password'] ?? '');
            $newRole = trim($input['role'] ?? '');

            if ($userId <= 0 || empty($nama) || empty($username) || !in_array($newRole, ['admin', 'kasir', 'owner'])) {
                throw new Exception('Data pembaruan karyawan tidak valid!');
            }

            if ($userId === (int)$_SESSION['user_id'] && !in_array($newRole, ['owner', 'admin'])) {
                throw new Exception('Anda tidak dapat menurunkan role akun Anda sendiri menjadi Kasir!');
            }

            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
            $stmtCheck->execute([$username, $userId]);
            if ($stmtCheck->fetchColumn() > 0) {
                throw new Exception('Username sudah dipakai akun lain!');
            }

            $pdo->beginTransaction();
            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmtUpd = $pdo->prepare("UPDATE users SET username = ?, password = ?, nama = ?, role = ? WHERE id = ?");
                $stmtUpd->execute([$username, $hashedPassword, $nama, $newRole, $userId]);
            } else {
                $stmtUpd = $pdo->prepare("UPDATE users SET username = ?, nama = ?, role = ? WHERE id = ?");
                $stmtUpd->execute([$username, $nama, $newRole, $userId]);
            }

            if ($userId === (int)$_SESSION['user_id']) {
                $_SESSION['username'] = $username;
                $_SESSION['nama'] = $nama;
                $_SESSION['role'] = $newRole;
            }

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$_SESSION['nama'], "Memperbarui data karyawan: {$nama} (@{$username}) - role {$newRole}", 'info']);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Data karyawan {$nama} berhasil diperbarui!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'delete_user':
            $userId = (int)($input['id'] ?? 0);
            if ($userId <= 0) {
                throw new Exception('ID karyawan tidak valid!');
            }
            if ($userId === (int)$_SESSION['user_id']) {
                throw new Exception('Anda tidak dapat menghapus akun yang sedang digunakan!');
            }

            $stmtTarget = $pdo->prepare("SELECT nama, username, role FROM users WHERE id = ?");
            $stmtTarget->execute([$userId]);
            $targetUser = $stmtTarget->fetch();
            if (!$targetUser) {
                throw new Exception('Akun karyawan tidak ditemukan!');
            }

            $pdo->beginTransaction();
            $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmtDel->execute([$userId]);

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$_SESSION['nama'], "Menghapus akun karyawan: {$targetUser['nama']} (@{$targetUser['username']}, role {$targetUser['role']})", 'warning']);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Akun karyawan {$targetUser['nama']} berhasil dihapus.",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'add_product':
            ensureProductImageColumn($pdo);

            $nama = trim($input['nama'] ?? '');
            $barcode = trim($input['barcode'] ?? '');
            $merk = trim($input['merk'] ?? '');
            $kategori = trim($input['kategori'] ?? '');
            $harga = (int)round((float)($input['harga'] ?? 0));
            $hargaModal = round((float)($input['harga_modal'] ?? $input['hargaModal'] ?? 0), 2);
            $satuan = trim($input['satuan'] ?? '');
            $stok = round((float)($input['stok'] ?? 0), 2);
            $minStok = round((float)($input['minStok'] ?? $input['min_stok'] ?? 0), 2);
            $konversi = trim($input['konversi'] ?? '');
            $pilihanWarna = trim($input['pilihan_warna'] ?? '');

            if (empty($nama) || empty($merk) || empty($kategori) || $harga <= 0 || $hargaModal < 0 || empty($satuan) || $stok < 0 || $minStok < 0) {
                throw new Exception('Input data produk tidak valid! Pastikan harga jual > 0 serta harga modal dan stok tidak negatif.');
            }

            if (empty($konversi)) {
                $konversi = "1 $satuan = 1 Unit";
            }

            $pilihanWarnaDb = !empty($pilihanWarna) ? $pilihanWarna : null;
            $barcodeDb = !empty($barcode) ? $barcode : null;
            $uploadedImagePath = handleProductImageUpload('gambar');

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO products (nama, barcode, merk, kategori, purchase_price, harga, harga_modal, satuan, stok, min_stok, konversi, pilihan_warna, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama, $barcodeDb, $merk, $kategori, $hargaModal, $harga, $hargaModal, $satuan, $stok, $minStok, $konversi, $pilihanWarnaDb, $uploadedImagePath]);

                $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
                $imgNote = $uploadedImagePath ? ', dengan foto produk' : '';
                $stmtLog->execute([$_SESSION['nama'], "Berhasil menambah material baru: {$nama} (Harga Modal: " . formatRupiah($hargaModal) . ", Stok: {$stok} {$satuan}{$imgNote})", 'sukses']);

                $pdo->commit();
            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                if ($uploadedImagePath) {
                    deleteOldProductImage($uploadedImagePath);
                }
                throw $e;
            }

            echo json_encode([
                'status' => 'success',
                'message' => "Material {$nama} berhasil ditambahkan!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'update_product':
            ensureProductImageColumn($pdo);

            $prodId = (int)($input['id'] ?? 0);
            $nama = trim($input['nama'] ?? '');
            $barcode = trim($input['barcode'] ?? '');
            $merk = trim($input['merk'] ?? '');
            $kategori = trim($input['kategori'] ?? '');
            $harga = (int)round((float)($input['harga'] ?? 0));
            $hargaModal = round((float)($input['harga_modal'] ?? $input['hargaModal'] ?? 0), 2);
            $satuan = trim($input['satuan'] ?? '');
            $stok = round((float)($input['stok'] ?? 0), 2);
            $minStok = round((float)($input['minStok'] ?? $input['min_stok'] ?? 0), 2);
            $konversi = trim($input['konversi'] ?? '');
            $pilihanWarna = trim($input['pilihan_warna'] ?? '');
            $hapusGambar = !empty($input['hapus_gambar']) && ($input['hapus_gambar'] === '1' || $input['hapus_gambar'] === 1 || $input['hapus_gambar'] === true || $input['hapus_gambar'] === 'true');

            if ($prodId <= 0 || empty($nama) || empty($merk) || empty($kategori) || $harga <= 0 || $hargaModal < 0 || empty($satuan) || $stok < 0 || $minStok < 0) {
                throw new Exception('Input pembaruan data produk tidak valid!');
            }

            $stmtExisting = $pdo->prepare("SELECT id, gambar FROM products WHERE id = ?");
            $stmtExisting->execute([$prodId]);
            $existingProd = $stmtExisting->fetch();
            if (!$existingProd) {
                throw new Exception('Material yang ingin diubah tidak ditemukan!');
            }

            if (empty($konversi)) {
                $konversi = "1 $satuan = 1 Unit";
            }

            $pilihanWarnaDb = !empty($pilihanWarna) ? $pilihanWarna : null;
            $barcodeDb = !empty($barcode) ? $barcode : null;
            $oldImagePath = $existingProd['gambar'] ?? null;
            $newImagePath = handleProductImageUpload('gambar');

            if ($newImagePath !== null) {
                $finalImagePath = $newImagePath;
            } elseif ($hapusGambar) {
                $finalImagePath = null;
            } else {
                $finalImagePath = $oldImagePath;
            }

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("UPDATE products SET nama = ?, barcode = ?, merk = ?, kategori = ?, purchase_price = ?, harga = ?, harga_modal = ?, satuan = ?, stok = ?, min_stok = ?, konversi = ?, pilihan_warna = ?, gambar = ? WHERE id = ?");
                $stmt->execute([$nama, $barcodeDb, $merk, $kategori, $hargaModal, $harga, $hargaModal, $satuan, $stok, $minStok, $konversi, $pilihanWarnaDb, $finalImagePath, $prodId]);

                $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
                $stmtLog->execute([$_SESSION['nama'], "Memperbarui material: {$nama} (Harga Modal: " . formatRupiah($hargaModal) . ", Stok: {$stok} {$satuan})", 'info']);

                $pdo->commit();
            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                if ($newImagePath) {
                    deleteOldProductImage($newImagePath);
                }
                throw $e;
            }

            // Hapus gambar lama jika diganti gambar baru atau dihapus secara eksplisit
            if ($oldImagePath && ($newImagePath !== null || $hapusGambar)) {
                deleteOldProductImage($oldImagePath);
            }

            echo json_encode([
                'status' => 'success',
                'message' => "Material {$nama} berhasil diperbarui!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'save_harga_grosir':
            $produkId = (int)($input['produk_id'] ?? 0);
            $tiers = $input['tiers'] ?? [];

            if ($produkId <= 0) {
                throw new Exception('ID produk tidak valid!');
            }

            $stmtCheckProd = $pdo->prepare("SELECT id, nama FROM products WHERE id = ?");
            $stmtCheckProd->execute([$produkId]);
            $prodRow = $stmtCheckProd->fetch();
            if (!$prodRow) {
                throw new Exception('Produk tidak ditemukan!');
            }

            $cleanTiers = [];
            foreach ($tiers as $t) {
                $minQty = round((float)($t['min_qty'] ?? 0), 2);
                $hargaSatuan = round((float)($t['harga_satuan'] ?? 0), 2);
                if ($minQty > 0 && $hargaSatuan > 0) {
                    $cleanTiers[(string)$minQty] = [
                        'min_qty' => $minQty,
                        'harga_satuan' => $hargaSatuan
                    ];
                }
            }
            usort($cleanTiers, function($a, $b) {
                return $a['min_qty'] <=> $b['min_qty'];
            });

            $pdo->beginTransaction();
            $stmtDelG = $pdo->prepare("DELETE FROM harga_grosir WHERE produk_id = ?");
            $stmtDelG->execute([$produkId]);

            if (!empty($cleanTiers)) {
                $stmtInsG = $pdo->prepare("INSERT INTO harga_grosir (produk_id, min_qty, harga_satuan) VALUES (?, ?, ?)");
                foreach ($cleanTiers as $ct) {
                    $stmtInsG->execute([$produkId, $ct['min_qty'], $ct['harga_satuan']]);
                }
            }

            $tierCount = count($cleanTiers);
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$_SESSION['nama'], "Memperbarui aturan harga grosir {$prodRow['nama']} ({$tierCount} tingkat harga)", 'info']);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Harga grosir untuk {$prodRow['nama']} berhasil disimpan!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'open_shift':
            $kasAwal = round((float)($input['kas_awal'] ?? 0), 2);
            if ($kasAwal < 0) {
                throw new Exception('Nominal modal kas awal tidak boleh negatif!');
            }

            $userId = (int)$_SESSION['user_id'];

            $pdo->beginTransaction();
            $stmtExist = $pdo->prepare("SELECT id FROM kasir_shifts WHERE user_id = ? AND status = 'buka' FOR UPDATE");
            $stmtExist->execute([$userId]);
            if ($stmtExist->fetch()) {
                throw new Exception('Anda masih memiliki shift kasir yang sedang terbuka!');
            }

            $stmtOpen = $pdo->prepare("INSERT INTO kasir_shifts (user_id, kas_awal, kas_akhir_sistem, status) VALUES (?, ?, ?, 'buka')");
            $stmtOpen->execute([$userId, $kasAwal, $kasAwal]);
            $shiftId = $pdo->lastInsertId();

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([$_SESSION['nama'], "Membuka Shift Kasir #{$shiftId} dengan modal kas awal " . formatRupiah($kasAwal), 'sukses']);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Shift Kasir #{$shiftId} berhasil dibuka!",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'close_shift':
            $shiftIdInput = (int)($input['shift_id'] ?? 0);
            $kasFisik = round((float)($input['kas_akhir_fisik'] ?? -1), 2);
            if ($kasFisik < 0) {
                throw new Exception('Nominal kas fisik di laci kasir tidak valid!');
            }

            $userId = (int)$_SESSION['user_id'];
            $role = $_SESSION['role'] ?? '';

            $pdo->beginTransaction();
            if ($shiftIdInput > 0 && in_array($role, ['owner', 'admin'])) {
                $stmtShift = $pdo->prepare("SELECT * FROM kasir_shifts WHERE id = ? AND status = 'buka' FOR UPDATE");
                $stmtShift->execute([$shiftIdInput]);
            } else {
                $stmtShift = $pdo->prepare("SELECT * FROM kasir_shifts WHERE user_id = ? AND status = 'buka' ORDER BY id DESC LIMIT 1 FOR UPDATE");
                $stmtShift->execute([$userId]);
            }
            $shift = $stmtShift->fetch();
            if (!$shift) {
                throw new Exception('Tidak ada shift kasir aktif yang dapat ditutup!');
            }

            $sid = (int)$shift['id'];
            $stmtSum = $pdo->prepare("
                SELECT COALESCE(SUM(total), 0)
                FROM transactions
                WHERE shift_id = ? AND status_transaksi = 'selesai' AND metode_pembayaran = 'Tunai'
            ");
            $stmtSum->execute([$sid]);
            $totalTunai = (float)$stmtSum->fetchColumn();

            $kasAwal = (float)$shift['kas_awal'];
            $kasSistem = round($kasAwal + $totalTunai, 2);
            $selisih = round($kasFisik - $kasSistem, 2);

            $stmtClose = $pdo->prepare("
                UPDATE kasir_shifts
                SET waktu_tutup = CURRENT_TIMESTAMP,
                    kas_akhir_sistem = ?,
                    kas_akhir_fisik = ?,
                    selisih = ?,
                    status = 'tutup'
                WHERE id = ?
            ");
            $stmtClose->execute([$kasSistem, $kasFisik, $selisih, $sid]);

            $selisihLabel = $selisih == 0
                ? 'Klop (Rp 0)'
                : (($selisih > 0 ? '+' : '-') . formatRupiah(abs($selisih)));
            $logType = ($selisih == 0) ? 'sukses' : 'warning';

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                $_SESSION['nama'],
                "Menutup Shift Kasir #{$sid} | Kas Sistem: " . formatRupiah($kasSistem) . " | Kas Fisik: " . formatRupiah($kasFisik) . " | Selisih: {$selisihLabel}",
                $logType
            ]);
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Shift Kasir #{$sid} berhasil ditutup! Selisih kas: {$selisihLabel}.",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'checkout':
            $pelanggan = trim($input['pelanggan'] ?? 'Pelanggan Umum');
            if (empty($pelanggan)) $pelanggan = 'Pelanggan Umum';
            
            $alamatPengiriman = trim($input['alamat_pengiriman'] ?? '');
            $modePengiriman = trim($input['mode_pengiriman'] ?? 'penuh');
            if (!in_array($modePengiriman, ['penuh', 'titip'])) {
                $modePengiriman = 'penuh';
            }
            $metode = trim($input['metode'] ?? 'Tunai');
            $cart = $input['cart'] ?? [];
            $bayarVal = (int)round((float)($input['bayar'] ?? 0));
            $diskonNotaInput = round((float)($input['diskon_nota'] ?? 0), 2);
            if ($diskonNotaInput < 0) $diskonNotaInput = 0;

            if (empty($cart)) {
                throw new Exception('Keranjang belanja kosong!');
            }

            $pdo->beginTransaction();

            // 0. Pastikan Shift Kasir sedang terbuka untuk operator aktif
            $currentUserId = (int)$_SESSION['user_id'];
            $stmtActiveShift = $pdo->prepare("SELECT * FROM kasir_shifts WHERE user_id = ? AND status = 'buka' ORDER BY id DESC LIMIT 1 FOR UPDATE");
            $stmtActiveShift->execute([$currentUserId]);
            $activeShift = $stmtActiveShift->fetch();
            if (!$activeShift) {
                throw new Exception('Shift kasir belum dibuka! Silakan klik "Buka Shift Kasir" dan masukkan kas awal sebelum memproses transaksi.');
            }
            $activeShiftId = (int)$activeShift['id'];

            // 1. Validasi & Hitung Subtotal + Harga Grosir + Diskon Item + HPP Aktual
            $subtotal = 0;
            $totalDiskonItem = 0;
            $totalHppFloat = 0.0;
            $itemsToProcess = [];
            $productCache = [];
            $remainingStock = [];

            $stmtGrosirCheck = $pdo->prepare("SELECT harga_satuan, min_qty FROM harga_grosir WHERE produk_id = ? AND min_qty <= ? ORDER BY min_qty DESC LIMIT 1");

            foreach ($cart as $item) {
                $prodId = (int)($item['productId'] ?? 0);
                $qty = round((float)($item['qty'] ?? 0), 2);

                if ($prodId <= 0 || $qty <= 0) continue;

                // Ambil info produk terupdate dengan row lock (sekali per produk)
                if (!isset($productCache[$prodId])) {
                    $stmtP = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
                    $stmtP->execute([$prodId]);
                    $product = $stmtP->fetch();

                    if (!$product) {
                        throw new Exception("Produk dengan ID {$prodId} tidak ditemukan!");
                    }
                    $productCache[$prodId] = $product;
                    $remainingStock[$prodId] = (float)$product['stok'];
                } else {
                    $product = $productCache[$prodId];
                }

                // Hitung faktor konversi satuan terhadap satuan utama
                $itemSatuan = trim($item['satuan'] ?? $product['satuan']);
                $conversionFactor = parseConversionFactor($product, $itemSatuan);

                $qtyBaseUnit = round($qty / $conversionFactor, 2);
                if ($qtyBaseUnit <= 0) {
                    $qtyBaseUnit = 0.01;
                }

                if ($remainingStock[$prodId] + 0.0001 < $qtyBaseUnit) {
                    throw new Exception("Stok produk {$product['nama']} tidak mencukupi! (Tersedia: {$remainingStock[$prodId]} {$product['satuan']})");
                }

                $remainingStock[$prodId] = max(0, round($remainingStock[$prodId] - $qtyBaseUnit, 2));

                // Tentukan harga satuan (terapkan harga grosir otomatis jika satuan utama memenuhi min_qty)
                $isGrosir = false;
                if ($itemSatuan === $product['satuan']) {
                    $stmtGrosirCheck->execute([$prodId, $qty]);
                    $grosirRow = $stmtGrosirCheck->fetch();
                    if ($grosirRow) {
                        $itemHarga = (float)$grosirRow['harga_satuan'];
                        $isGrosir = true;
                    } else {
                        $itemHarga = (float)$product['harga'];
                    }
                } else {
                    $itemHarga = isset($item['harga']) ? (float)$item['harga'] : ((float)$product['harga'] / $conversionFactor);
                }

                $grossItemTotal = (int)round($itemHarga * $qty);
                $diskonItem = round((float)($item['diskon_item'] ?? 0), 2);
                if ($diskonItem < 0) $diskonItem = 0;
                if ($diskonItem > $grossItemTotal) $diskonItem = $grossItemTotal;
                $diskonItemInt = (int)round($diskonItem);

                $itemNetSubtotal = max(0, $grossItemTotal - $diskonItemInt);
                $subtotal += $itemNetSubtotal;
                $totalDiskonItem += $diskonItemInt;

                // Hitung HPP berdasarkan harga_modal aktual produk (proporsional terhadap satuan konversi)
                $hargaModalBase = isset($product['harga_modal']) ? (float)$product['harga_modal'] : 0.0;
                $itemHpp = $hargaModalBase * ($qty / $conversionFactor);
                $totalHppFloat += $itemHpp;

                $varian = trim($item['varian'] ?? '');
                $namaTampil = !empty($varian) ? "{$product['nama']} [Warna: {$varian}]" : $product['nama'];

                // Hitung qty yang diambil langsung hari ini (untuk fitur Titip Material / Partial Delivery)
                if ($modePengiriman === 'titip') {
                    $qtyDiambil = round((float)($item['qty_diambil'] ?? 0), 2);
                    if ($qtyDiambil < 0) $qtyDiambil = 0;
                    if ($qtyDiambil > $qty) $qtyDiambil = $qty;
                } else {
                    $qtyDiambil = $qty;
                }

                $itemsToProcess[] = [
                    'product_id' => $product['id'],
                    'nama' => $namaTampil,
                    'harga' => (int)round($itemHarga),
                    'harga_exact' => $itemHarga,
                    'diskon_item' => $diskonItemInt,
                    'is_grosir' => $isGrosir,
                    'subtotal_item' => $itemNetSubtotal,
                    'satuan' => $itemSatuan,
                    'satuan_utama' => $product['satuan'],
                    'varian' => !empty($varian) ? $varian : null,
                    'qty' => $qty,
                    'qty_diambil' => $qtyDiambil,
                    'sisa_titipan' => max(0, round($qty - $qtyDiambil, 2))
                ];
            }

            if (empty($itemsToProcess)) {
                throw new Exception('Tidak ada item valid untuk diproses!');
            }

            // Tentukan status pengiriman keseluruhan nota
            $allTaken = true;
            $anyTaken = false;
            foreach ($itemsToProcess as $itCheck) {
                if ($itCheck['qty_diambil'] > 0.0001) $anyTaken = true;
                if ($itCheck['qty_diambil'] + 0.0001 < $itCheck['qty']) $allTaken = false;
            }
            if ($allTaken) {
                $statusPengiriman = 'selesai';
            } elseif ($anyTaken) {
                $statusPengiriman = 'sebagian';
            } else {
                $statusPengiriman = 'titip';
            }

            // Diskon Nota tidak boleh melebihi subtotal setelah diskon item
            $diskonNotaInt = (int)round(min($diskonNotaInput, $subtotal));
            $dpp = max(0, $subtotal - $diskonNotaInt);
            $tax = (int)round($dpp * 0.11);
            $totalVal = $dpp + $tax;

            if ($metode === 'Tunai' && $bayarVal < $totalVal) {
                throw new Exception('Nominal pembayaran tunai kurang!');
            }

            $kembalianVal = ($metode === 'Tunai') ? ($bayarVal - $totalVal) : 0;
            $txNo = "TX-" . rand(100000, 999999);
            $dateStr = date('Y-m-d');
            $isQrisMidtrans = (stripos($metode, 'qris') !== false || stripos($metode, 'midtrans') !== false);

            // Jika metode pembayaran adalah QRIS Midtrans, buat Snap Token ke Midtrans Sandbox sebelum commit
            $snapToken = null;
            $snapRedirectUrl = null;
            $paymentStatusInit = $isQrisMidtrans ? 'pending' : 'paid';
            $bayarToSave = $isQrisMidtrans ? 0 : (($metode === 'Tunai') ? $bayarVal : $totalVal);

            if ($isQrisMidtrans) {
                $snapPayload = buildMidtransSnapPayload($txNo, $totalVal, $pelanggan, '');
                $snapRes = midtransCreateSnapTransaction($snapPayload);
                $snapToken = $snapRes['snap_token'];
                $snapRedirectUrl = $snapRes['redirect_url'];
            }

            // 2. Simpan Transaksi Utama
            $stmtTx = $pdo->prepare("
                INSERT INTO transactions (shift_id, user_id, nota_no, pelanggan, alamat_pengiriman, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, payment_status, snap_token)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'selesai', ?, ?, ?)
            ");
            $stmtTx->execute([
                $activeShiftId,
                $currentUserId,
                $txNo,
                $pelanggan,
                !empty($alamatPengiriman) ? $alamatPengiriman : null,
                $metode,
                $subtotal,
                $diskonNotaInt,
                $tax,
                $totalVal,
                $bayarToSave,
                $kembalianVal,
                $statusPengiriman,
                $paymentStatusInit,
                $snapToken
            ]);
            $txId = $pdo->lastInsertId();

            // 3. Simpan Detail Item & Kurangi Stok Produk (akumulasi per product_id)
            $stmtItem = $pdo->prepare("
                INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan, catatan_varian)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $initialDeliveryItems = [];
            foreach ($itemsToProcess as &$it) {
                $stmtItem->execute([$txId, $it['product_id'], $it['qty'], $it['qty_diambil'], $it['harga'], $it['diskon_item'], $it['satuan'], $it['varian']]);
                $it['transaction_item_id'] = (int)$pdo->lastInsertId();
                if ($it['qty_diambil'] > 0) {
                    $initialDeliveryItems[] = $it;
                }
            }
            unset($it);

            // Jika mode titip & ada sebagian barang yang langsung diambil hari ini, catat Batch Pengiriman #1 otomatis
            if ($statusPengiriman === 'sebagian' && !empty($initialDeliveryItems)) {
                $noSjAwal = "SJ-" . date('ymd') . "-" . rand(1000, 9999);
                $stmtPengAwal = $pdo->prepare("
                    INSERT INTO pengiriman_titipan (transaction_id, no_surat_jalan, penerima, alamat_tujuan, catatan, user_id)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmtPengAwal->execute([
                    $txId,
                    $noSjAwal,
                    $pelanggan,
                    !empty($alamatPengiriman) ? $alamatPengiriman : null,
                    'Pengambilan Tahap 1 (Saat Transaksi Kasir)',
                    $currentUserId
                ]);
                $pengAwalId = $pdo->lastInsertId();

                $stmtPengItemAwal = $pdo->prepare("
                    INSERT INTO pengiriman_titipan_items (pengiriman_id, transaction_item_id, product_id, qty_kirim, satuan)
                    VALUES (?, ?, ?, ?, ?)
                ");
                foreach ($initialDeliveryItems as $di) {
                    $stmtPengItemAwal->execute([$pengAwalId, $di['transaction_item_id'], $di['product_id'], $di['qty_diambil'], $di['satuan']]);
                }
            }

            $stmtUpdStok = $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?");
            foreach ($remainingStock as $prodId => $newStok) {
                $stmtUpdStok->execute([$newStok, $prodId]);
            }

            // 4. Jurnal Pembukuan Akuntansi (Double-Entry Seimbang)
            // Untuk QRIS Midtrans, jurnal dicatat otomatis setelah status settlement/capture terverifikasi
            $totalDiskonAll = $totalDiskonItem + $diskonNotaInt;
            $totalHpp = (int)round($totalHppFloat);

            if (!$isQrisMidtrans) {
                $jrnId1 = "JRN-" . rand(1000, 9999);
                $jrnId2 = "JRN-" . rand(1000, 9999);
                $stmtJrn = $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

                $descJurnalSales = "Penjualan Kasir [Pelanggan: {$pelanggan}, Metode: {$metode}] - Nota #{$txNo}";

                // Jurnal 1: Kas (Debit) + Potongan Penjualan jika ada (Debit) = Pendapatan Penjualan (Kredit)
                $stmtJrn->execute([$jrnId1, $txId, $dateStr, '111', 'Kas Toko', $totalVal, 0, $descJurnalSales]);
                if ($totalDiskonAll > 0) {
                    $stmtJrn->execute([$jrnId1, $txId, $dateStr, '412', 'Potongan / Diskon Penjualan', $totalDiskonAll, 0, "Diskon Item & Nota - Nota #{$txNo}"]);
                    $stmtJrn->execute([$jrnId1, $txId, $dateStr, '411', 'Pendapatan Penjualan', 0, $totalVal + $totalDiskonAll, $descJurnalSales]);
                } else {
                    $stmtJrn->execute([$jrnId1, $txId, $dateStr, '411', 'Pendapatan Penjualan', 0, $totalVal, $descJurnalSales]);
                }

                // Jurnal 2: HPP (Debit 511), Persediaan Barang (Kredit 113) berdasarkan harga_modal aktual
                if ($totalHpp > 0) {
                    $descJurnalHpp = "Pelepasan HPP Material (Harga Modal Aktual) - Nota #{$txNo}";
                    $stmtJrn->execute([$jrnId2, $txId, $dateStr, '511', 'HPP (Beban Pokok Penjualan)', $totalHpp, 0, $descJurnalHpp]);
                    $stmtJrn->execute([$jrnId2, $txId, $dateStr, '113', 'Persediaan Barang', 0, $totalHpp, $descJurnalHpp]);
                }
            }

            // Perbarui kas_akhir_sistem pada shift aktif
            recalculateShiftCash($pdo, $activeShiftId);

            // 5. Catat ke Log Audit Keamanan
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $diskonInfo = $totalDiskonAll > 0 ? (", Diskon: " . formatRupiah($totalDiskonAll)) : "";
            $titipInfo = $statusPengiriman !== 'selesai' ? (", Mode: Titip Material [" . strtoupper($statusPengiriman) . "]") : "";
            $qrisLogNote = $isQrisMidtrans ? " [Menunggu Pembayaran QRIS Midtrans]" : "";
            $stmtLog->execute([$_SESSION['nama'], "Sukses Transaksi #{$txNo} senilai " . formatRupiah($totalVal) . " (HPP: " . formatRupiah($totalHpp) . "{$diskonInfo}{$titipInfo}, Pelanggan: {$pelanggan}){$qrisLogNote}", $isQrisMidtrans ? 'info' : 'sukses']);

            // Cek jika ada produk yang stoknya habis/menyentuh limit untuk auto-warning
            foreach ($remainingStock as $prodId => $newStok) {
                $prodInfo = $productCache[$prodId];
                $minStokVal = (float)$prodInfo['min_stok'];

                if ($newStok <= $minStokVal) {
                    $stmtLog->execute(['System Monitor', "Peringatan: Stok {$prodInfo['nama']} dibawah limit minimum ({$newStok} {$prodInfo['satuan']})", 'warning']);
                }
            }

            $pdo->commit();

            // Format data nota untuk pop-up receipt
            $notaData = [
                'id' => (int)$txId,
                'txNo' => $txNo,
                'kasir_nama' => $_SESSION['nama'],
                'subtotal' => $subtotal,
                'diskon_nota' => $diskonNotaInt,
                'total_diskon_item' => $totalDiskonItem,
                'tax' => $tax,
                'total' => $totalVal,
                'bayar' => $bayarToSave,
                'kembalian' => $kembalianVal,
                'pelanggan' => $pelanggan,
                'alamat_pengiriman' => $alamatPengiriman,
                'metode' => $metode,
                'payment_status' => $paymentStatusInit,
                'snap_token' => $snapToken,
                'redirect_url' => $snapRedirectUrl,
                'status_transaksi' => 'selesai',
                'status_pengiriman' => $statusPengiriman,
                'tanggal' => date('d/m/Y H:i'),
                'items' => array_map(function($it) {
                    return [
                        'nama' => $it['nama'],
                        'qty' => $it['qty'],
                        'qty_diambil' => $it['qty_diambil'],
                        'sisa_titipan' => $it['sisa_titipan'],
                        'satuan' => $it['satuan'],
                        'harga' => $it['harga'],
                        'diskon_item' => $it['diskon_item'],
                        'is_grosir' => $it['is_grosir'],
                        'subtotal_item' => $it['subtotal_item']
                    ];
                }, $itemsToProcess)
            ];

            echo json_encode([
                'status' => 'success',
                'message' => $isQrisMidtrans
                    ? 'Silakan selesaikan pembayaran QRIS Midtrans pada popup.'
                    : ($statusPengiriman === 'selesai'
                        ? 'Transaksi berhasil diproses!'
                        : 'Transaksi Titip Material berhasil dicatat! Sisa barang dapat diambil bertahap di menu Titip Material.'),
                'snap_token' => $snapToken,
                'redirect_url' => $snapRedirectUrl,
                'payment_status' => $paymentStatusInit,
                'nota' => $notaData,
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'ambil_titipan':
            $txId = (int)($input['transaction_id'] ?? 0);
            $penerima = trim($input['penerima'] ?? '');
            $supirKendaraan = trim($input['supir_kendaraan'] ?? '');
            $alamatTujuan = trim($input['alamat_tujuan'] ?? '');
            $catatan = trim($input['catatan'] ?? '');
            $itemsInput = $input['items'] ?? [];

            if ($txId <= 0) {
                throw new Exception('ID transaksi titipan tidak valid!');
            }
            if (empty($itemsInput) || !is_array($itemsInput)) {
                throw new Exception('Pilih minimal satu material yang akan diambil/dikirim!');
            }

            $pdo->beginTransaction();

            $stmtTx = $pdo->prepare("SELECT * FROM transactions WHERE id = ? FOR UPDATE");
            $stmtTx->execute([$txId]);
            $tx = $stmtTx->fetch();

            if (!$tx) {
                throw new Exception('Transaksi tidak ditemukan!');
            }
            if (($tx['status_transaksi'] ?? 'selesai') !== 'selesai') {
                throw new Exception("Transaksi #{$tx['nota_no']} berstatus {$tx['status_transaksi']}, tidak dapat dilakukan pengiriman titipan!");
            }

            if (empty($penerima)) {
                $penerima = $tx['pelanggan'];
            }
            if (empty($alamatTujuan)) {
                $alamatTujuan = $tx['alamat_pengiriman'] ?? '';
            }

            // Ambil dan kunci semua item transaksi
            $stmtItems = $pdo->prepare("
                SELECT ti.*, p.nama AS produk_nama
                FROM transaction_items ti
                LEFT JOIN products p ON p.id = ti.product_id
                WHERE ti.transaction_id = ?
                FOR UPDATE
            ");
            $stmtItems->execute([$txId]);
            $txItemsMap = [];
            foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $txItemsMap[(int)$row['id']] = $row;
            }

            $deliveries = [];
            $summaryParts = [];
            foreach ($itemsInput as $reqItem) {
                $tiId = (int)($reqItem['transaction_item_id'] ?? 0);
                $qtyKirim = round((float)($reqItem['qty_kirim'] ?? 0), 2);
                if ($tiId <= 0 || $qtyKirim <= 0) continue;

                if (!isset($txItemsMap[$tiId])) {
                    throw new Exception("Item transaksi #{$tiId} tidak ditemukan pada nota ini!");
                }
                $itemRow = $txItemsMap[$tiId];
                $qtyTotal = (float)$itemRow['qty'];
                $qtySudah = (float)$itemRow['qty_diambil'];
                $sisa = max(0, round($qtyTotal - $qtySudah, 2));

                if ($qtyKirim > $sisa + 0.0001) {
                    throw new Exception("Jumlah kirim {$itemRow['produk_nama']} ({$qtyKirim} {$itemRow['satuan']}) melebihi sisa titipan ({$sisa} {$itemRow['satuan']})!");
                }

                $deliveries[] = [
                    'transaction_item_id' => $tiId,
                    'product_id' => (int)$itemRow['product_id'],
                    'produk_nama' => $itemRow['produk_nama'] ?? ('Produk #' . $itemRow['product_id']),
                    'qty_kirim' => $qtyKirim,
                    'satuan' => $itemRow['satuan'],
                    'new_qty_diambil' => min($qtyTotal, round($qtySudah + $qtyKirim, 2))
                ];
                $txItemsMap[$tiId]['qty_diambil'] = min($qtyTotal, round($qtySudah + $qtyKirim, 2));
                $summaryParts[] = "{$itemRow['produk_nama']} ({$qtyKirim} {$itemRow['satuan']})";
            }

            if (empty($deliveries)) {
                throw new Exception('Masukkan jumlah pengambilan (> 0) minimal pada satu material!');
            }

            // Buat record batch pengiriman + No Surat Jalan unik
            $noSuratJalan = "SJ-" . date('ymd') . "-" . rand(1000, 9999);
            $stmtInsPeng = $pdo->prepare("
                INSERT INTO pengiriman_titipan (transaction_id, no_surat_jalan, penerima, supir_kendaraan, alamat_tujuan, catatan, user_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtInsPeng->execute([
                $txId,
                $noSuratJalan,
                $penerima,
                !empty($supirKendaraan) ? $supirKendaraan : null,
                !empty($alamatTujuan) ? $alamatTujuan : null,
                !empty($catatan) ? $catatan : null,
                (int)$_SESSION['user_id']
            ]);
            $pengirimanId = (int)$pdo->lastInsertId();

            $stmtInsPengItem = $pdo->prepare("
                INSERT INTO pengiriman_titipan_items (pengiriman_id, transaction_item_id, product_id, qty_kirim, satuan)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmtUpdTi = $pdo->prepare("UPDATE transaction_items SET qty_diambil = ? WHERE id = ?");

            foreach ($deliveries as $d) {
                $stmtInsPengItem->execute([$pengirimanId, $d['transaction_item_id'], $d['product_id'], $d['qty_kirim'], $d['satuan']]);
                $stmtUpdTi->execute([$d['new_qty_diambil'], $d['transaction_item_id']]);
            }

            // Cek apakah seluruh item nota sudah selesai diambil 100%
            $allDone = true;
            foreach ($txItemsMap as $rowCheck) {
                if ((float)$rowCheck['qty_diambil'] + 0.0001 < (float)$rowCheck['qty']) {
                    $allDone = false;
                    break;
                }
            }
            $newStatusPengiriman = $allDone ? 'selesai' : 'sebagian';

            $stmtUpdTxPeng = $pdo->prepare("
                UPDATE transactions
                SET status_pengiriman = ?,
                    alamat_pengiriman = COALESCE(NULLIF(alamat_pengiriman, ''), ?)
                WHERE id = ?
            ");
            $stmtUpdTxPeng->execute([$newStatusPengiriman, !empty($alamatTujuan) ? $alamatTujuan : null, $txId]);

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                $_SESSION['nama'],
                "Pengiriman Bertahap #{$noSuratJalan} untuk Nota #{$tx['nota_no']} (Penerima: {$penerima}) — " . implode(', ', $summaryParts) . " [Status: " . strtoupper($newStatusPengiriman) . "]",
                'sukses'
            ]);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Pengambilan bertahap berhasil dicatat! Surat Jalan #{$noSuratJalan} siap dicetak.",
                'pengiriman_id' => $pengirimanId,
                'no_surat_jalan' => $noSuratJalan,
                'transaction_id' => $txId,
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'void_transaction':
            $txId = (int)($input['transaction_id'] ?? 0);
            $statusBaru = trim($input['status_baru'] ?? 'void');
            $alasan = trim($input['alasan'] ?? '');

            if ($txId <= 0) {
                throw new Exception('ID transaksi tidak valid!');
            }
            if (!in_array($statusBaru, ['void', 'retur'])) {
                throw new Exception('Jenis pembatalan harus berupa void atau retur!');
            }
            if (empty($alasan)) {
                throw new Exception('Alasan Void / Retur wajib diisi untuk keperluan audit!');
            }

            $pdo->beginTransaction();

            // 1. Kunci baris transaksi & cek status
            $stmtTx = $pdo->prepare("SELECT * FROM transactions WHERE id = ? FOR UPDATE");
            $stmtTx->execute([$txId]);
            $tx = $stmtTx->fetch();

            if (!$tx) {
                throw new Exception('Transaksi tidak ditemukan!');
            }
            if (($tx['status_transaksi'] ?? 'selesai') !== 'selesai') {
                throw new Exception("Transaksi #{$tx['nota_no']} sudah berstatus {$tx['status_transaksi']} dan tidak dapat diproses ulang!");
            }

            // 2. Kembalikan stok semua produk pada transaksi ini (memperhitungkan konversi satuan)
            $stmtItems = $pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = ?");
            $stmtItems->execute([$txId]);
            $txItems = $stmtItems->fetchAll();

            $stmtProdLock = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
            $stmtRestoreStok = $pdo->prepare("UPDATE products SET stok = ROUND(stok + ?, 2) WHERE id = ?");

            foreach ($txItems as $it) {
                $stmtProdLock->execute([(int)$it['product_id']]);
                $prod = $stmtProdLock->fetch();
                if ($prod) {
                    $convFactor = parseConversionFactor($prod, $it['satuan']);
                    $qtyBaseRestore = round((float)$it['qty'] / $convFactor, 2);
                    if ($qtyBaseRestore <= 0) $qtyBaseRestore = 0.01;
                    $stmtRestoreStok->execute([$qtyBaseRestore, (int)$prod['id']]);
                }
            }

            // 3. Catat Jurnal Balik Otomatis (Reversal Entry - menukar Debet & Kredit agar neraca tetap 100% seimbang)
            $stmtOrigJrn = $pdo->prepare("SELECT * FROM jurnal WHERE transaction_id = ? ORDER BY id ASC");
            $stmtOrigJrn->execute([$txId]);
            $origEntries = $stmtOrigJrn->fetchAll();

            $labelAksi = strtoupper($statusBaru);
            $revJrnNo = "REV-" . rand(1000, 9999);
            $revDate = date('Y-m-d');
            $stmtInsRev = $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

            if (!empty($origEntries)) {
                foreach ($origEntries as $orig) {
                    $revDesc = "[{$labelAksi}] Jurnal Balik Nota #{$tx['nota_no']} (Alasan: {$alasan})";
                    $stmtInsRev->execute([
                        $revJrnNo,
                        $txId,
                        $revDate,
                        $orig['ref'],
                        $orig['akun'],
                        (int)$orig['k'], // Tukar Kredit asli ke Debet
                        (int)$orig['d'], // Tukar Debet asli ke Kredit
                        $revDesc
                    ]);
                }
            } else {
                // Fallback jika transaksi lama belum punya link transaction_id di jurnal
                $revDesc = "[{$labelAksi}] Jurnal Balik Nota #{$tx['nota_no']} (Alasan: {$alasan})";
                $stmtInsRev->execute([$revJrnNo, $txId, $revDate, '411', 'Pendapatan Penjualan', (int)$tx['total'], 0, $revDesc]);
                $stmtInsRev->execute([$revJrnNo, $txId, $revDate, '111', 'Kas Toko', 0, (int)$tx['total'], $revDesc]);
            }

            // 4. Perbarui status transaksi
            $stmtUpdTx = $pdo->prepare("UPDATE transactions SET status_transaksi = ?, catatan_void = ? WHERE id = ?");
            $stmtUpdTx->execute([$statusBaru, $alasan, $txId]);

            // 5. Sinkronkan ulang kas_akhir_sistem pada shift kasir terkait jika ada
            if (!empty($tx['shift_id'])) {
                recalculateShiftCash($pdo, (int)$tx['shift_id']);
            }

            // 6. Catat ke Log Audit Keamanan
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                $_SESSION['nama'],
                "{$labelAksi} Transaksi #{$tx['nota_no']} senilai " . formatRupiah($tx['total']) . " (Alasan: {$alasan}) - Stok dikembalikan & Jurnal Balik #{$revJrnNo} otomatis tercatat",
                'warning'
            ]);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Transaksi #{$tx['nota_no']} berhasil di-{$statusBaru}! Stok dikembalikan dan Jurnal Balik #{$revJrnNo} telah dicatat.",
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'clear_logs':
            $pdo->beginTransaction();
            $pdo->exec("TRUNCATE TABLE activity_logs");

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute(['System Guard', 'Log sistem dibersihkan oleh ' . $_SESSION['nama'], 'info']);
            
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => 'Log aktivitas berhasil dibersihkan.',
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'reset_jurnal':
            $pdo->beginTransaction();

            // Matikan foreign key check agar bisa truncate aman
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
            $pdo->exec("TRUNCATE TABLE pengiriman_titipan_items");
            $pdo->exec("TRUNCATE TABLE pengiriman_titipan");
            $pdo->exec("TRUNCATE TABLE transaction_items");
            $pdo->exec("TRUNCATE TABLE transactions");
            $pdo->exec("TRUNCATE TABLE kasir_shifts");
            $pdo->exec("TRUNCATE TABLE jurnal");
            $pdo->exec("TRUNCATE TABLE activity_logs");
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

            // Reset stok produk default
            $stocks = [
                1 => 12, // Semen
                2 => 35, // Pipa
                3 => 8,  // Besi
                4 => 4,  // Cat
                5 => 50  // Kayu
            ];

            $stmtUpd = $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?");
            foreach ($stocks as $id => $stok) {
                $stmtUpd->execute([$stok, $id]);
            }

            // Seed Modal Awal
            $stmtJ = $pdo->prepare("INSERT INTO jurnal (jurnal_no, tanggal, ref, akun, d, k, `desc`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtJ->execute(['JRN-001', '2026-05-18', '111', 'Kas Toko', 15000000, 0, 'Inisialisasi Modal Operasional Awal']);
            $stmtJ->execute(['JRN-001', '2026-05-18', '411', 'Pendapatan Penjualan', 0, 15000000, 'Inisialisasi Modal Operasional Awal']);

            // Seed Log Awal
            $stmtL = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtL->execute([$_SESSION['nama'], 'Melakukan reset basis data keuangan dan inisialisasi ulang Jurnal', 'warning']);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => 'Data keuangan dan jurnal umum berhasil di-reset.',
                'state' => getGlobalState($pdo)
            ]);
            break;

        case 'chatbot':
            $message = trim($input['message'] ?? '');
            if (empty($message)) {
                throw new Exception('Pesan tidak boleh kosong.');
            }

            $msgLower = mb_strtolower($message, 'UTF-8');
            $role = $_SESSION['role'] ?? 'kasir';
            $userId = (int)($_SESSION['user_id'] ?? 0);
            $userName = $_SESSION['nama'] ?? 'Pengguna';
            $isOwnerOrAdmin = in_array($role, ['owner', 'admin']);

            $fmtQty = function($val) {
                $r = round((float)$val, 2);
                return (floor($r) == $r) ? (string)(int)$r : rtrim(rtrim(number_format($r, 2, '.', ''), '0'), '.');
            };

            $intent = 'help';
            $reply = '';
            $suggestions = [];
            $actionHint = null;

            // Ambil semua produk + grosir dari DB untuk pencocokan real-time
            $allProducts = $pdo->query("SELECT * FROM products ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
            $grosirByProd = [];
            try {
                foreach ($pdo->query("SELECT produk_id, min_qty, harga_satuan FROM harga_grosir ORDER BY min_qty ASC")->fetchAll(PDO::FETCH_ASSOC) as $gr) {
                    $grosirByProd[(int)$gr['produk_id']][] = $gr;
                }
            } catch (Exception $e) {
                $grosirByProd = [];
            }

            // Deteksi pola keyword per intent
            $hasMeasureNumber = preg_match('/(\d+(?:[.,]\d+)?)\s*(m2|m²|meter\s*persegi|m3|m³|meter|\bm\b)/u', $msgLower, $measureMatch);
            $hasAnyNumber = preg_match('/(\d+(?:[.,]\d+)?)/', $msgLower, $anyNumMatch);

            $isEstimatorAsk = preg_match('/\b(estimasi|simulasi|hitung|kebutuhan|butuh\s+berapa|kalkulator|rekomendasi|plester|plesteran|acian|pasang\s+bata|ngecat|cor\s+beton)\b/u', $msgLower) || $hasMeasureNumber;
            $isTitipanAsk = preg_match('/\b(titip|titipan|partial|belum\s+diambil|sisa\s+barang|bertahap|diambil\s+sebagian|surat\s+jalan)\b/u', $msgLower);
            $isSalesAsk = preg_match('/\b(omzet|omset|penjualan|pendapatan|laporan|hari\s+ini|ringkasan|laba|profit|hpp|saldo\s+kas|keuangan|transaksi\s+hari)\b/u', $msgLower);
            $isShiftAsk = preg_match('/\b(shift|kasir\s+aktif|kas\s+laci|modal\s+kas|buka\s+kasir|tutup\s+kasir)\b/u', $msgLower);
            $isLowStockAsk = preg_match('/\b(menipis|habis|kritis|reorder|limit|minimum|stok\s+rendah|hampir\s+habis|peringatan\s+stok|alert\s+stok)\b/u', $msgLower);

            // ------------------------------------------------------------------
            // 1. SIMULASI / REKOMENDASI KEBUTUHAN MATERIAL PROYEK
            // ------------------------------------------------------------------
            if ($isEstimatorAsk) {
                $intent = 'estimasi_material';
                $rawVal = 0.0;
                if ($hasMeasureNumber) {
                    $rawVal = (float)str_replace(',', '.', $measureMatch[1]);
                } elseif ($hasAnyNumber) {
                    $rawVal = (float)str_replace(',', '.', $anyNumMatch[1]);
                }

                $wantsCat = preg_match('/\b(cat|dinding|tembok|ngecat)\b/u', $msgLower);
                $wantsSemen = preg_match('/\b(semen|plester|plesteran|bata|acian|cor|beton)\b/u', $msgLower);
                $wantsKeramik = preg_match('/\b(keramik|lantai|ubin|papan|kayu)\b/u', $msgLower);
                $wantsBesi = preg_match('/\b(besi|pipa)\b/u', $msgLower);

                // Jika tidak menyebut jenis spesifik, tampilkan panduan + contoh simulasi
                if (!$wantsCat && !$wantsSemen && !$wantsKeramik && !$wantsBesi) {
                    $wantsCat = true;
                    $wantsSemen = true;
                }

                $lines = [];
                $lines[] = "🧮 **Simulasi & Rekomendasi Kebutuhan Material Proyek**";

                if ($wantsCat) {
                    $luas = $rawVal > 0 ? $rawVal : 50;
                    $lapis = 2;
                    if (preg_match('/(\d+)\s*lapis/u', $msgLower, $lm)) {
                        $lapis = max(1, (int)$lm[1]);
                    }
                    $catProd = null;
                    foreach ($allProducts as $pr) {
                        if (stripos($pr['kategori'], 'cat') !== false || stripos($pr['nama'], 'cat') !== false) {
                            $catProd = $pr;
                            break;
                        }
                    }
                    $isiLiter = 2.5;
                    if ($catProd && !empty($catProd['konversi']) && preg_match('/=\s*(\d+(?:\.\d+)?)\s*(liter|l\b)/i', $catProd['konversi'], $km)) {
                        $isiLiter = max(0.5, (float)$km[1]);
                    }
                    $totalLiter = round(($luas * $lapis) / 10, 2);
                    $qtyPailExact = round($totalLiter / $isiLiter, 2);
                    $qtyPail = (int)ceil($qtyPailExact);

                    $lines[] = "";
                    $lines[] = "🎨 **Cat Tembok (Luas {$fmtQty($luas)} m², {$lapis} lapis, daya sebar 10 m²/L):**";
                    $lines[] = "• Kebutuhan cat: **{$fmtQty($totalLiter)} Liter** ({$fmtQty($qtyPailExact)} kemasan @ {$fmtQty($isiLiter)}L)";
                    $lines[] = "• Rekomendasi beli: **{$qtyPail} " . ($catProd ? $catProd['satuan'] : 'Pail') . "**";
                    if ($catProd) {
                        $estHarga = (int)round($catProd['harga'] * $qtyPail);
                        $stokStatus = ((float)$catProd['stok'] >= $qtyPail) ? "Stok cukup ({$fmtQty($catProd['stok'])} {$catProd['satuan']})" : "⚠ Stok gudang hanya {$fmtQty($catProd['stok'])} {$catProd['satuan']}";
                        $lines[] = "• Referensi katalog: **{$catProd['nama']}** — Estimasi **" . formatRupiah($estHarga) . "** | {$stokStatus}";
                    }
                }

                if ($wantsSemen) {
                    $luas = $rawVal > 0 ? $rawVal : 40;
                    $koef = 0.25;
                    $jobLabel = "Plesteran 1.5cm (0.25 Sak/m²)";
                    $satArea = "m²";
                    if (preg_match('/\bbata\b/u', $msgLower)) {
                        $koef = 0.35;
                        $jobLabel = "Pasangan Bata (0.35 Sak/m²)";
                    } elseif (preg_match('/\bacian\b/u', $msgLower)) {
                        $koef = 0.10;
                        $jobLabel = "Acian Dinding (0.10 Sak/m²)";
                    } elseif (preg_match('/\b(cor|beton)\b/u', $msgLower)) {
                        $koef = 8.0;
                        $jobLabel = "Cor Beton 1:2:3 (8.0 Sak/m³)";
                        $satArea = "m³";
                    }
                    $qtyExact = round($luas * $koef * 1.05, 2); // +5% cadangan
                    $qtySak = (int)ceil($qtyExact);

                    $semenProd = null;
                    foreach ($allProducts as $pr) {
                        if (stripos($pr['kategori'], 'semen') !== false || stripos($pr['nama'], 'semen') !== false) {
                            $semenProd = $pr;
                            break;
                        }
                    }

                    $lines[] = "";
                    $lines[] = "🧱 **Semen — {$jobLabel} (Area {$fmtQty($luas)} {$satArea} + 5% waste):**";
                    $lines[] = "• Estimasi eksak: **{$fmtQty($qtyExact)} Sak** → Rekomendasi beli: **{$qtySak} Sak**";
                    if ($semenProd) {
                        $unitHarga = (float)$semenProd['harga'];
                        $grosirNote = '';
                        if (!empty($grosirByProd[(int)$semenProd['id']])) {
                            foreach (array_reverse($grosirByProd[(int)$semenProd['id']]) as $gt) {
                                if ($qtySak >= (float)$gt['min_qty']) {
                                    $unitHarga = (float)$gt['harga_satuan'];
                                    $grosirNote = " (Harga Grosir ≥{$fmtQty($gt['min_qty'])}!)";
                                    break;
                                }
                            }
                        }
                        $estHarga = (int)round($unitHarga * $qtySak);
                        $stokStatus = ((float)$semenProd['stok'] >= $qtySak) ? "Stok cukup ({$fmtQty($semenProd['stok'])} {$semenProd['satuan']})" : "⚠ Stok gudang hanya {$fmtQty($semenProd['stok'])} {$semenProd['satuan']}";
                        $lines[] = "• Referensi katalog: **{$semenProd['nama']}** — Estimasi **" . formatRupiah($estHarga) . "**{$grosirNote} | {$stokStatus}";
                    }
                }

                if ($wantsKeramik) {
                    $luas = $rawVal > 0 ? $rawVal : 24;
                    $qtyExact = round($luas * 1.10, 2); // asumsi 1 m²/dus + 10% cadangan potong
                    $qtyDus = (int)ceil($qtyExact);

                    $keramikProd = null;
                    foreach ($allProducts as $pr) {
                        if (stripos($pr['nama'], 'keramik') !== false || stripos($pr['kategori'], 'keramik') !== false || stripos($pr['kategori'], 'kayu') !== false) {
                            $keramikProd = $pr;
                            break;
                        }
                    }

                    $lines[] = "";
                    $lines[] = "🪵 **Keramik / Penutup Bidang (Luas {$fmtQty($luas)} m² + 10% cadangan potong):**";
                    $lines[] = "• Estimasi eksak (asumsi 1 m²/dus): **{$fmtQty($qtyExact)} Dus** → Rekomendasi beli: **{$qtyDus} Dus/Lembar**";
                    if ($keramikProd) {
                        $estHarga = (int)round($keramikProd['harga'] * $qtyDus);
                        $lines[] = "• Referensi katalog terdekat: **{$keramikProd['nama']}** (" . formatRupiah($keramikProd['harga']) . "/{$keramikProd['satuan']}) — Est. " . formatRupiah($estHarga) . " | Stok: {$fmtQty($keramikProd['stok'])} {$keramikProd['satuan']}";
                    }
                }

                if ($wantsBesi) {
                    $panjang = $rawVal > 0 ? $rawVal : 60;
                    $isPipa = (bool)preg_match('/\bpipa\b/u', $msgLower);
                    $perBatang = $isPipa ? 4.0 : 12.0;
                    $targetKat = $isPipa ? 'pipa' : 'besi';

                    $barProd = null;
                    foreach ($allProducts as $pr) {
                        if (stripos($pr['kategori'], $targetKat) !== false || stripos($pr['nama'], $targetKat) !== false) {
                            $barProd = $pr;
                            break;
                        }
                    }
                    if ($barProd && !empty($barProd['konversi']) && preg_match('/=\s*(\d+(?:\.\d+)?)\s*(meter|m\b)/i', $barProd['konversi'], $km)) {
                        $perBatang = max(1.0, (float)$km[1]);
                    }
                    $qtyExact = round(($panjang / $perBatang) * 1.05, 2);
                    $qtyBtg = (int)ceil($qtyExact);

                    $lines[] = "";
                    $lines[] = "📏 **" . ($isPipa ? 'Pipa PVC' : 'Besi Beton') . " (Panjang {$fmtQty($panjang)} m, @ {$fmtQty($perBatang)} m/batang + 5% waste):**";
                    $lines[] = "• Estimasi eksak: **{$fmtQty($qtyExact)} Batang** → Rekomendasi beli: **{$qtyBtg} Batang**";
                    if ($barProd) {
                        $estHarga = (int)round($barProd['harga'] * $qtyBtg);
                        $lines[] = "• Referensi katalog: **{$barProd['nama']}** — Estimasi **" . formatRupiah($estHarga) . "** | Stok: {$fmtQty($barProd['stok'])} {$barProd['satuan']}";
                    }
                }

                $lines[] = "";
                $lines[] = "💡 *Tips: Anda juga dapat langsung klik tombol **Kalkulator Proyek** di halaman Kasir untuk memasukkan hasil ke keranjang.*";
                $reply = implode("\n", $lines);
                $suggestions = ['Hitung semen plester 60 m2', 'Estimasi keramik 36 m2', 'Cek stok menipis'];
                if (in_array($role, ['owner', 'kasir'])) {
                    $actionHint = ['label' => 'Buka Kalkulator Proyek', 'action' => 'open_estimator'];
                }

            // ------------------------------------------------------------------
            // 2. CEK DAFTAR TRANSAKSI TITIP MATERIAL (SISA BARANG DI GUDANG)
            // ------------------------------------------------------------------
            } elseif ($isTitipanAsk) {
                $intent = 'cek_titipan';
                try {
                    $stmtTitip = $pdo->query("
                        SELECT t.id, t.nota_no, t.pelanggan, t.status_pengiriman, t.created_at,
                               ti.qty, ti.qty_diambil, ti.satuan, ti.catatan_varian, p.nama AS produk_nama
                        FROM transactions t
                        JOIN transaction_items ti ON ti.transaction_id = t.id
                        LEFT JOIN products p ON p.id = ti.product_id
                        WHERE t.status_transaksi = 'selesai'
                          AND t.status_pengiriman IN ('titip', 'sebagian')
                          AND (ti.qty - ti.qty_diambil) > 0.001
                        ORDER BY t.id DESC
                    ");
                    $rowsTitip = $stmtTitip->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($rowsTitip)) {
                        $reply = "✅ **Status Titip Material Gudang:**\nSaat ini tidak ada transaksi titip material yang masih memiliki sisa barang belum diambil. Semua pengiriman sudah tuntas!";
                    } else {
                        $grouped = [];
                        foreach ($rowsTitip as $rt) {
                            $nota = $rt['nota_no'];
                            if (!isset($grouped[$nota])) {
                                $grouped[$nota] = [
                                    'pelanggan' => $rt['pelanggan'],
                                    'status' => $rt['status_pengiriman'],
                                    'tanggal' => date('d/m/Y', strtotime($rt['created_at'])),
                                    'items' => []
                                ];
                            }
                            $sisa = max(0, round((float)$rt['qty'] - (float)$rt['qty_diambil'], 2));
                            $namaItem = !empty($rt['catatan_varian']) ? "{$rt['produk_nama']} ({$rt['catatan_varian']})" : ($rt['produk_nama'] ?? 'Material');
                            $grouped[$nota]['items'][] = "{$namaItem}: sisa **{$fmtQty($sisa)} {$rt['satuan']}** (dari {$fmtQty($rt['qty'])})";
                        }

                        $lines = ["🚚 **Daftar Transaksi Titip Material Aktif (" . count($grouped) . " Nota):**"];
                        $counter = 0;
                        foreach ($grouped as $notaNo => $g) {
                            $counter++;
                            if ($counter > 8) {
                                $lines[] = "• ...dan " . (count($grouped) - 8) . " nota titipan lainnya.";
                                break;
                            }
                            $stLabel = $g['status'] === 'titip' ? 'Titip Penuh' : 'Ambil Sebagian';
                            $lines[] = "";
                            $lines[] = "**{$notaNo}** — {$g['pelanggan']} ({$stLabel}, {$g['tanggal']})";
                            foreach ($g['items'] as $itTxt) {
                                $lines[] = "  • {$itTxt}";
                            }
                        }
                        $reply = implode("\n", $lines);
                        $actionHint = ['label' => 'Buka Menu Titip Material', 'action' => 'goto_titipan'];
                    }
                } catch (Exception $e) {
                    $reply = "⚠ Data titip material belum tersedia. Pastikan query SQL Tahap 3 sudah dijalankan di phpMyAdmin.";
                }
                $suggestions = ['Material apa yang stoknya menipis?', 'Cek stok semen'];

            // ------------------------------------------------------------------
            // 3. RINGKASAN PENJUALAN / OMZET HARI INI & STATUS SHIFT KASIR
            // ------------------------------------------------------------------
            } elseif ($isSalesAsk || $isShiftAsk) {
                // RBAC Check ketat untuk Kasir
                if (!$isOwnerOrAdmin) {
                    if ($isShiftAsk && !$isSalesAsk) {
                        $intent = 'status_shift_kasir';
                        $stmtMyShift = $pdo->prepare("SELECT * FROM kasir_shifts WHERE user_id = ? AND status = 'buka' ORDER BY id DESC LIMIT 1");
                        $stmtMyShift->execute([$userId]);
                        $myShift = $stmtMyShift->fetch(PDO::FETCH_ASSOC);

                        if ($myShift) {
                            $stmtStat = $pdo->prepare("
                                SELECT COUNT(*) AS jml_tx,
                                       COALESCE(SUM(CASE WHEN metode_pembayaran = 'Tunai' THEN total ELSE 0 END), 0) AS total_tunai,
                                       COALESCE(SUM(CASE WHEN metode_pembayaran != 'Tunai' THEN total ELSE 0 END), 0) AS total_non_tunai
                                FROM transactions
                                WHERE shift_id = ? AND status_transaksi = 'selesai'
                            ");
                            $stmtStat->execute([(int)$myShift['id']]);
                            $st = $stmtStat->fetch(PDO::FETCH_ASSOC);
                            $kasSistem = (float)$myShift['kas_awal'] + (float)$st['total_tunai'];

                            $reply = "🕒 **Status Shift Kasir Anda Saat Ini:**\n"
                                . "• Shift Aktif: **#{$myShift['id']}** (Buka: " . date('d/m/Y H:i', strtotime($myShift['waktu_buka'])) . ")\n"
                                . "• Modal Kas Awal: **" . formatRupiah($myShift['kas_awal']) . "**\n"
                                . "• Transaksi Shift Ini: **{$st['jml_tx']} nota**\n"
                                . "• Penjualan Tunai: **" . formatRupiah($st['total_tunai']) . "** | Non-Tunai: **" . formatRupiah($st['total_non_tunai']) . "**\n"
                                . "• Total Kas Sistem di Laci: **" . formatRupiah($kasSistem) . "**";
                        } else {
                            $reply = "🕒 **Status Shift Kasir Anda:**\nSaat ini Anda **belum membuka shift kasir**. Silakan buka menu **Transaksi Kasir** dan klik **Buka Shift Kasir** sebelum memproses pembayaran.";
                        }
                        $suggestions = ['Material yang stoknya menipis', 'Cek titip material', 'Hitung cat dinding 50 m2'];
                    } else {
                        $intent = 'rbac_denied';
                        $reply = "🔒 **Akses Dibatasi (Role: KASIR)**\nMaaf, ringkasan omzet, laporan keuangan, HPP/laba, dan rekap shift seluruh toko hanya dapat diakses oleh **Owner** dan **Admin**.\n\nSebagai **Kasir**, Anda tetap dapat menanyakan:\n• Cek stok produk & material menipis\n• Cek status shift Anda sendiri\n• Daftar titip material pelanggan\n• Simulasi kebutuhan material proyek";
                        $suggestions = ['Cek status shift saya', 'Material yang stoknya menipis', 'Cek titip material'];
                    }
                } else {
                    $intent = 'ringkasan_penjualan_shift';
                    // 1. Ringkasan Penjualan Hari Ini
                    $stmtToday = $pdo->query("
                        SELECT
                            COUNT(CASE WHEN status_transaksi = 'selesai' THEN 1 END) AS tx_selesai,
                            COUNT(CASE WHEN status_transaksi IN ('void','retur') THEN 1 END) AS tx_batal,
                            COALESCE(SUM(CASE WHEN status_transaksi = 'selesai' THEN total ELSE 0 END), 0) AS omzet_hari_ini,
                            COALESCE(SUM(CASE WHEN status_transaksi = 'selesai' AND metode_pembayaran = 'Tunai' THEN total ELSE 0 END), 0) AS tunai_hari_ini,
                            COALESCE(SUM(CASE WHEN status_transaksi = 'selesai' AND metode_pembayaran != 'Tunai' THEN total ELSE 0 END), 0) AS non_tunai_hari_ini,
                            COALESCE(SUM(CASE WHEN status_transaksi = 'selesai' THEN diskon_nota ELSE 0 END), 0) AS diskon_hari_ini
                        FROM transactions
                        WHERE DATE(created_at) = CURDATE()
                    ");
                    $today = $stmtToday->fetch(PDO::FETCH_ASSOC);

                    // 2. HPP Hari Ini & Saldo Kas Keseluruhan dari Jurnal
                    $hppToday = (float)$pdo->query("SELECT COALESCE(SUM(d - k), 0) FROM jurnal WHERE ref = '511' AND tanggal = CURDATE()")->fetchColumn();
                    $saldoKas = (float)$pdo->query("SELECT COALESCE(SUM(d - k), 0) FROM jurnal WHERE ref = '111'")->fetchColumn();
                    $estLabaKotor = max(0, (float)$today['omzet_hari_ini'] - $hppToday);

                    // 3. Status Shift Kasir Aktif
                    $openShifts = $pdo->query("
                        SELECT ks.*, u.nama AS kasir_nama
                        FROM kasir_shifts ks
                        LEFT JOIN users u ON u.id = ks.user_id
                        WHERE ks.status = 'buka'
                        ORDER BY ks.id DESC
                    ")->fetchAll(PDO::FETCH_ASSOC);

                    $lines = [];
                    $lines[] = "📊 **Ringkasan Operasional Hari Ini (" . date('d/m/Y') . ")**";
                    $lines[] = "• Transaksi Selesai: **{$today['tx_selesai']} nota**" . ((int)$today['tx_batal'] > 0 ? " (Void/Retur: {$today['tx_batal']})" : "");
                    $lines[] = "• Total Omzet Hari Ini: **" . formatRupiah($today['omzet_hari_ini']) . "**";
                    $lines[] = "  ↳ Tunai: " . formatRupiah($today['tunai_hari_ini']) . " | Non-Tunai: " . formatRupiah($today['non_tunai_hari_ini']);
                    if ($hppToday > 0) {
                        $lines[] = "• HPP Terjual Hari Ini: **" . formatRupiah($hppToday) . "** (Est. Laba Kotor: **" . formatRupiah($estLabaKotor) . "**)";
                    }
                    $lines[] = "• Saldo Kas Toko (Buku Besar 111): **" . formatRupiah($saldoKas) . "**";

                    $lines[] = "";
                    $lines[] = "🕒 **Status Shift Kasir Aktif (" . count($openShifts) . "):**";
                    if (empty($openShifts)) {
                        $lines[] = "• Tidak ada shift kasir yang sedang dibuka saat ini.";
                        $lastShift = $pdo->query("
                            SELECT ks.*, u.nama AS kasir_nama
                            FROM kasir_shifts ks
                            LEFT JOIN users u ON u.id = ks.user_id
                            ORDER BY ks.id DESC LIMIT 1
                        ")->fetch(PDO::FETCH_ASSOC);
                        if ($lastShift) {
                            $sel = (float)($lastShift['selisih'] ?? 0);
                            $selTxt = $sel == 0 ? 'Klop (Rp 0)' : (($sel > 0 ? '+' : '-') . formatRupiah(abs($sel)));
                            $lines[] = "• Shift terakhir (#{$lastShift['id']} — {$lastShift['kasir_nama']}): Ditutup, Selisih **{$selTxt}**.";
                        }
                    } else {
                        foreach ($openShifts as $os) {
                            $lines[] = "• **Shift #{$os['id']}** — {$os['kasir_nama']} (Buka " . date('H:i', strtotime($os['waktu_buka'])) . ") | Kas Awal: " . formatRupiah($os['kas_awal']) . " | Kas Sistem: **" . formatRupiah($os['kas_akhir_sistem']) . "**";
                        }
                    }

                    $reply = implode("\n", $lines);
                    $suggestions = ['Material yang stoknya menipis', 'Cek titip material aktif', 'Hitung semen plester 50 m2'];
                }

            // ------------------------------------------------------------------
            // 4. CEK MATERIAL STOK MENIPIS (stok <= min_stok)
            // ------------------------------------------------------------------
            } elseif ($isLowStockAsk) {
                $intent = 'stok_menipis';
                $lowProds = $pdo->query("
                    SELECT nama, merk, kategori, stok, min_stok, satuan
                    FROM products
                    WHERE stok <= min_stok
                    ORDER BY (stok / NULLIF(min_stok, 0)) ASC, stok ASC
                ")->fetchAll(PDO::FETCH_ASSOC);

                if (empty($lowProds)) {
                    $reply = "✅ **Status Stok Gudang Aman!**\nSeluruh material saat ini masih berada di atas batas stok minimum.";
                } else {
                    $lines = ["⚠️ **Daftar Material dengan Stok Menipis (" . count($lowProds) . " Item):**"];
                    foreach ($lowProds as $lp) {
                        $lines[] = "• **{$lp['nama']}** ({$lp['kategori']}) — Sisa: **{$fmtQty($lp['stok'])} {$lp['satuan']}** *(Min: {$fmtQty($lp['min_stok'])})*";
                    }
                    $lines[] = "";
                    $lines[] = "Segera lakukan pemesanan ulang (reorder) ke supplier terkait.";
                    $reply = implode("\n", $lines);
                    $actionHint = ['label' => 'Buka Inventaris & Stok', 'action' => 'goto_stok'];
                }
                $suggestions = $isOwnerOrAdmin
                    ? ['Omzet & shift kasir hari ini', 'Cek titip material', 'Hitung cat dinding 50 m2']
                    : ['Cek titip material', 'Cek status shift saya', 'Hitung cat dinding 50 m2'];

            // ------------------------------------------------------------------
            // 5. CEK STOK / HARGA / GROSIR PRODUK SPESIFIK ATAU SEMUA PRODUK
            // ------------------------------------------------------------------
            } else {
                // Coba cocokkan nama/merk/kategori produk dalam pesan
                $stopWords = [
                    'cek', 'stok', 'stock', 'harga', 'grosir', 'berapa', 'ada', 'apa', 'yang', 'saja',
                    'produk', 'material', 'barang', 'katalog', 'daftar', 'semua', 'list', 'toko',
                    'tolong', 'dong', 'ya', 'di', 'saya', 'mau', 'lihat', 'info', 'tanya', 'sisa',
                    'masih', 'tersedia', 'jual', 'modal', 'satuan', 'untuk', 'dan', 'atau', 'ini'
                ];
                $rawTokens = preg_split('/[\s,\.\?\!\/\-]+/u', $msgLower, -1, PREG_SPLIT_NO_EMPTY);
                $queryTokens = array_values(array_filter($rawTokens, function($tk) use ($stopWords) {
                    return mb_strlen($tk, 'UTF-8') >= 2 && !in_array($tk, $stopWords);
                }));

                $matchedProducts = [];
                if (!empty($queryTokens)) {
                    foreach ($allProducts as $pr) {
                        $haystack = mb_strtolower($pr['nama'] . ' ' . $pr['merk'] . ' ' . $pr['kategori'] . ' ' . ($pr['barcode'] ?? ''), 'UTF-8');
                        $score = 0;
                        foreach ($queryTokens as $tk) {
                            if (strpos($haystack, $tk) !== false) {
                                $score++;
                            }
                        }
                        if ($score > 0) {
                            $pr['_score'] = $score;
                            $matchedProducts[] = $pr;
                        }
                    }
                    usort($matchedProducts, function($a, $b) {
                        return $b['_score'] <=> $a['_score'];
                    });
                }

                $isGeneralCatalogAsk = preg_match('/\b(stok|stock|harga|produk|material|barang|katalog|grosir|daftar)\b/u', $msgLower);

                if (!empty($matchedProducts)) {
                    $intent = 'cek_produk';
                    $topMatches = array_slice($matchedProducts, 0, 5);
                    $lines = ["📦 **Informasi Material Real-Time (Database):**"];
                    foreach ($topMatches as $mp) {
                        $isLow = (float)$mp['stok'] <= (float)$mp['min_stok'];
                        $stBadge = $isLow ? '⚠️ Menipis' : '✅ Aman';
                        $lines[] = "";
                        $lines[] = "**{$mp['nama']}** ({$mp['kategori']} — {$mp['merk']})";
                        $lines[] = "• Stok: **{$fmtQty($mp['stok'])} {$mp['satuan']}** (Min: {$fmtQty($mp['min_stok'])}) • {$stBadge}";
                        $hargaLine = "• Harga Jual: **" . formatRupiah($mp['harga']) . " / {$mp['satuan']}**";
                        if ($isOwnerOrAdmin) {
                            $hargaLine .= " | Modal (HPP): " . formatRupiah($mp['harga_modal'] ?? 0);
                        }
                        $lines[] = $hargaLine;
                        if (!empty($mp['konversi'])) {
                            $lines[] = "• Konversi: `{$mp['konversi']}`";
                        }
                        if (!empty($grosirByProd[(int)$mp['id']])) {
                            $gParts = array_map(function($g) use ($fmtQty, $mp) {
                                return "≥{$fmtQty($g['min_qty'])} {$mp['satuan']}: " . formatRupiah($g['harga_satuan']);
                            }, $grosirByProd[(int)$mp['id']]);
                            $lines[] = "• Harga Grosir: **" . implode(' | ', $gParts) . "**";
                        }
                    }
                    $reply = implode("\n", $lines);
                    $suggestions = ['Material yang stoknya menipis', 'Cek titip material', 'Hitung semen plester 50 m2'];
                } elseif ($isGeneralCatalogAsk) {
                    $intent = 'daftar_stok';
                    $lines = ["📦 **Ringkasan Stok Katalog Material (" . count($allProducts) . " Produk):**"];
                    foreach (array_slice($allProducts, 0, 10) as $ap) {
                        $flag = ((float)$ap['stok'] <= (float)$ap['min_stok']) ? '⚠️' : '✅';
                        $lines[] = "• {$flag} **{$ap['nama']}**: **{$fmtQty($ap['stok'])} {$ap['satuan']}** (" . formatRupiah($ap['harga']) . ")";
                    }
                    if (count($allProducts) > 10) {
                        $lines[] = "• ...dan " . (count($allProducts) - 10) . " produk lainnya.";
                    }
                    $lines[] = "";
                    $lines[] = "Ketik nama produk spesifik (misal: *cek stok semen* atau *harga dulux*) untuk detail lengkap & grosir.";
                    $reply = implode("\n", $lines);
                    $suggestions = ['Material yang stoknya menipis', 'Cek stok semen', 'Cek titip material'];
                } else {
                    // Fallback / Bantuan / Sapaan
                    $intent = 'help';
                    $roleUpper = strtoupper($role);
                    $lines = [
                        "👋 Halo **{$userName}** (*Role: {$roleUpper}*)! Saya **BuildTrust AI Assistant** yang terhubung langsung ke database toko secara real-time.",
                        "",
                        "Berikut hal yang bisa Anda tanyakan kepada saya:",
                        "• 📦 **Cek Stok & Harga:** *\"Cek stok semen\"*, *\"Harga cat dulux\"*, atau *\"Material yang stoknya menipis\"*",
                        "• 🚚 **Titip Material:** *\"Cek daftar titip material yang belum diambil\"*",
                        "• 🧮 **Simulasi Proyek:** *\"Hitung cat tembok 50 m2\"*, *\"Estimasi semen plester 40 m2\"*, atau *\"Kebutuhan keramik 30 m2\"*"
                    ];
                    if ($isOwnerOrAdmin) {
                        $lines[] = "• 📊 **Omzet & Shift (Owner/Admin):** *\"Ringkasan penjualan hari ini dan status shift kasir\"*";
                    } else {
                        $lines[] = "• 🕒 **Shift Anda:** *\"Cek status shift kasir saya\"*";
                    }
                    $reply = implode("\n", $lines);
                    $suggestions = $isOwnerOrAdmin
                        ? ['Omzet & shift hari ini', 'Material yang stoknya menipis', 'Cek titip material', 'Hitung cat dinding 50 m2']
                        : ['Material yang stoknya menipis', 'Cek status shift saya', 'Cek titip material', 'Hitung cat dinding 50 m2'];
                }
            }

            // Simpan riwayat percakapan ke chatbot_logs (aman jika tabel belum dibuat)
            try {
                $stmtChatLog = $pdo->prepare("INSERT INTO chatbot_logs (user_id, role, pertanyaan, intent, jawaban) VALUES (?, ?, ?, ?, ?)");
                $stmtChatLog->execute([$userId > 0 ? $userId : null, $role, $message, $intent, $reply]);
            } catch (Exception $e) {
                // Abaikan jika tabel chatbot_logs belum diinisialisasi di phpMyAdmin
            }

            echo json_encode([
                'status' => 'success',
                'intent' => $intent,
                'reply' => $reply,
                'suggestions' => $suggestions,
                'action_hint' => $actionHint,
                'timestamp' => date('H:i')
            ]);
            break;

        // =========================================================================
        // TAHAP 6: ENDPOINT PUBLIK & STAFF UNTUK KATALOG BELANJA KONSUMEN (store.php)
        // =========================================================================
        case 'get_public_products':
            $grosirMap = [];
            try {
                $stmtGr = $pdo->query("SELECT id, produk_id, min_qty, harga_satuan FROM harga_grosir ORDER BY produk_id ASC, min_qty ASC");
                foreach ($stmtGr->fetchAll(PDO::FETCH_ASSOC) as $g) {
                    $pid = (int)$g['produk_id'];
                    $grosirMap[$pid][] = [
                        'id' => (int)$g['id'],
                        'min_qty' => (float)$g['min_qty'],
                        'harga_satuan' => (float)$g['harga_satuan']
                    ];
                }
            } catch (Exception $e) {
                $grosirMap = [];
            }

            $stmtPub = $pdo->query("SELECT * FROM products WHERE stok > 0 ORDER BY kategori ASC, nama ASC");
            $rawProds = $stmtPub->fetchAll(PDO::FETCH_ASSOC);
            $publicProducts = [];
            $categoriesSet = [];

            foreach ($rawProds as $p) {
                $katClean = trim($p['kategori'] ?? 'Lainnya');
                if ($katClean === '') $katClean = 'Lainnya';
                $categoriesSet[$katClean] = true;

                $pid = (int)$p['id'];
                $publicProducts[] = [
                    'id' => $pid,
                    'nama' => $p['nama'],
                    'merk' => $p['merk'],
                    'kategori' => $katClean,
                    'harga' => (int)$p['harga'],
                    'satuan' => $p['satuan'],
                    'stok' => (float)$p['stok'],
                    'konversi' => $p['konversi'] ?? '',
                    'pilihan_warna' => $p['pilihan_warna'] ?? null,
                    'gambar' => $p['gambar'] ?? null,
                    'grosir' => $grosirMap[$pid] ?? []
                ];
            }

            $categories = array_keys($categoriesSet);
            sort($categories);

            echo json_encode([
                'status' => 'success',
                'products' => $publicProducts,
                'categories' => $categories
            ]);
            break;

        case 'create_online_order':
            $namaPembeli = trim($input['nama_pembeli'] ?? '');
            $noHp = trim($input['no_hp'] ?? '');
            $metodePengambilan = trim($input['metode_pengambilan'] ?? 'ambil_toko');
            $alamat = trim($input['alamat'] ?? '');
            $metodePembayaran = trim($input['metode_pembayaran'] ?? 'Bayar di Toko / COD');
            $catatanPembeli = trim($input['catatan_pembeli'] ?? '');
            $cart = $input['cart'] ?? [];

            if (empty($namaPembeli)) {
                throw new Exception('Nama pembeli wajib diisi!');
            }
            if (empty($noHp) || strlen(preg_replace('/[^0-9]/', '', $noHp)) < 8) {
                throw new Exception('Nomor WhatsApp / HP tidak valid!');
            }
            if (!in_array($metodePengambilan, ['ambil_toko', 'kirim_alamat'])) {
                $metodePengambilan = 'ambil_toko';
            }
            if ($metodePengambilan === 'kirim_alamat' && empty($alamat)) {
                throw new Exception('Alamat lengkap wajib diisi untuk layanan Kirim ke Alamat!');
            }
            if (empty($cart) || !is_array($cart)) {
                throw new Exception('Keranjang belanja Anda masih kosong!');
            }

            $pdo->beginTransaction();

            $subtotal = 0;
            $itemsToProcess = [];
            $productCache = [];
            $remainingStock = [];
            $stmtGrosirCheck = $pdo->prepare("SELECT harga_satuan, min_qty FROM harga_grosir WHERE produk_id = ? AND min_qty <= ? ORDER BY min_qty DESC LIMIT 1");

            foreach ($cart as $item) {
                $prodId = (int)($item['productId'] ?? 0);
                $qty = round((float)($item['qty'] ?? 0), 2);
                if ($prodId <= 0 || $qty <= 0) continue;

                if (!isset($productCache[$prodId])) {
                    $stmtP = $pdo->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
                    $stmtP->execute([$prodId]);
                    $product = $stmtP->fetch();
                    if (!$product) {
                        throw new Exception("Produk dengan ID {$prodId} tidak ditemukan!");
                    }
                    $productCache[$prodId] = $product;
                    $remainingStock[$prodId] = (float)$product['stok'];
                } else {
                    $product = $productCache[$prodId];
                }

                if ($remainingStock[$prodId] + 0.0001 < $qty) {
                    throw new Exception("Stok {$product['nama']} tidak mencukupi (tersisa {$remainingStock[$prodId]} {$product['satuan']}).");
                }
                $remainingStock[$prodId] = max(0, round($remainingStock[$prodId] - $qty, 2));

                // Cek harga grosir otomatis
                $isGrosir = false;
                $stmtGrosirCheck->execute([$prodId, $qty]);
                $grosirRow = $stmtGrosirCheck->fetch();
                if ($grosirRow) {
                    $itemHarga = (float)$grosirRow['harga_satuan'];
                    $isGrosir = true;
                } else {
                    $itemHarga = (float)$product['harga'];
                }

                $itemSubtotal = (int)round($itemHarga * $qty);
                $subtotal += $itemSubtotal;

                $varian = trim($item['varian'] ?? '');
                $namaTampil = !empty($varian) ? "{$product['nama']} [Warna: {$varian}]" : $product['nama'];

                $itemsToProcess[] = [
                    'product_id' => (int)$product['id'],
                    'nama' => $namaTampil,
                    'qty' => $qty,
                    'harga' => (int)round($itemHarga),
                    'satuan' => $product['satuan'],
                    'varian' => !empty($varian) ? $varian : null,
                    'is_grosir' => $isGrosir,
                    'subtotal_item' => $itemSubtotal
                ];
            }

            if (empty($itemsToProcess)) {
                throw new Exception('Tidak ada item valid dalam keranjang!');
            }

            $tax = (int)round($subtotal * 0.11);
            $totalVal = $subtotal + $tax;
            $orderNo = "ORD-" . date('ymd') . "-" . rand(1000, 9999);
            $isQrisMidtrans = (stripos($metodePembayaran, 'qris') !== false || stripos($metodePembayaran, 'midtrans') !== false);

            $snapToken = null;
            $snapRedirectUrl = null;
            $paymentStatusInit = $isQrisMidtrans ? 'pending' : 'unpaid';

            if ($isQrisMidtrans) {
                $snapPayload = buildMidtransSnapPayload($orderNo, $totalVal, $namaPembeli, $noHp);
                $snapRes = midtransCreateSnapTransaction($snapPayload);
                $snapToken = $snapRes['snap_token'];
                $snapRedirectUrl = $snapRes['redirect_url'];
            }

            $stmtInsTx = $pdo->prepare("
                INSERT INTO transactions (
                    shift_id, user_id, jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, no_hp,
                    alamat_pengiriman, alamat_kirim, metode_pengambilan, metode_pembayaran,
                    subtotal, diskon_nota, tax, total, bayar, kembalian,
                    status_transaksi, status_pengiriman, status_pesanan, payment_status, snap_token, catatan_pembeli
                ) VALUES (
                    NULL, NULL, 'online_customer', ?, ?, ?, ?, ?,
                    ?, ?, ?, ?,
                    ?, 0.00, ?, ?, 0, 0,
                    'selesai', 'titip', 'menunggu_konfirmasi', ?, ?, ?
                )
            ");
            $alamatDb = !empty($alamat) ? $alamat : null;
            $stmtInsTx->execute([
                $orderNo,
                $namaPembeli,
                $namaPembeli,
                $noHp,
                $noHp,
                $alamatDb,
                $alamatDb,
                $metodePengambilan,
                $metodePembayaran,
                $subtotal,
                $tax,
                $totalVal,
                $paymentStatusInit,
                $snapToken,
                !empty($catatanPembeli) ? $catatanPembeli : null
            ]);
            $txId = (int)$pdo->lastInsertId();

            $stmtInsItem = $pdo->prepare("
                INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan, catatan_varian)
                VALUES (?, ?, ?, 0.00, ?, 0.00, ?, ?)
            ");
            foreach ($itemsToProcess as $it) {
                $stmtInsItem->execute([$txId, $it['product_id'], $it['qty'], $it['harga'], $it['satuan'], $it['varian']]);
            }

            // Kurangi stok gudang untuk menahan / reservasi pesanan online
            $stmtUpdStok = $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?");
            foreach ($remainingStock as $pid => $newStok) {
                $stmtUpdStok->execute([$newStok, $pid]);
            }

            // Catat log masuknya pesanan online
            $modeLabel = $metodePengambilan === 'kirim_alamat' ? 'Kirim ke Alamat' : 'Ambil di Toko';
            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                "Online Store ({$namaPembeli})",
                "Pesanan Online baru #{$orderNo} senilai " . formatRupiah($totalVal) . " ({$modeLabel}, {$metodePembayaran}, HP: {$noHp})",
                'info'
            ]);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => $isQrisMidtrans
                    ? "Pesanan #{$orderNo} berhasil dibuat! Silakan selesaikan pembayaran QRIS Midtrans."
                    : "Pesanan #{$orderNo} berhasil dibuat! Tim toko kami akan segera mengonfirmasi pesanan Anda.",
                'snap_token' => $snapToken,
                'redirect_url' => $snapRedirectUrl,
                'order' => [
                    'id' => $txId,
                    'nota_no' => $orderNo,
                    'pelanggan' => $namaPembeli,
                    'no_hp_pembeli' => $noHp,
                    'metode_pengambilan' => $metodePengambilan,
                    'alamat_pengiriman' => $alamat,
                    'metode_pembayaran' => $metodePembayaran,
                    'catatan_pembeli' => $catatanPembeli,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $totalVal,
                    'status_pesanan' => 'menunggu_konfirmasi',
                    'payment_status' => $paymentStatusInit,
                    'snap_token' => $snapToken,
                    'redirect_url' => $snapRedirectUrl,
                    'tanggal' => date('d/m/Y H:i'),
                    'items' => $itemsToProcess
                ]
            ]);
            break;

        case 'track_online_order':
            $query = trim($_GET['query'] ?? $input['query'] ?? '');
            if (empty($query)) {
                throw new Exception('Masukkan Nomor Order (contoh: ORD-...) atau Nomor HP untuk melacak pesanan.');
            }

            $qUpper = strtoupper($query);
            $qDigits = normalizePhoneDigits($query);

            $stmtAllOnline = $pdo->query("
                SELECT * FROM transactions
                WHERE jenis_order = 'online_customer'
                ORDER BY id DESC
                LIMIT 200
            ");
            $candidates = $stmtAllOnline->fetchAll(PDO::FETCH_ASSOC);
            $matched = [];

            foreach ($candidates as $row) {
                $notaMatch = strtoupper($row['nota_no']) === $qUpper;
                $hpRaw = !empty($row['no_hp_pembeli']) ? $row['no_hp_pembeli'] : ($row['no_hp'] ?? '');
                $hpDigits = normalizePhoneDigits($hpRaw);
                $hpMatch = (strlen($qDigits) >= 8 && !empty($hpDigits) && ($hpDigits === $qDigits || strpos($hpDigits, $qDigits) !== false));
                if ($notaMatch || $hpMatch) {
                    $matched[] = $row;
                    if (count($matched) >= 10) break;
                }
            }

            if (empty($matched)) {
                echo json_encode([
                    'status' => 'success',
                    'orders' => [],
                    'message' => 'Pesanan tidak ditemukan. Periksa kembali Nomor Order atau Nomor HP Anda.'
                ]);
                break;
            }

            $ids = array_map(function($r) { return (int)$r['id']; }, $matched);
            $ph = implode(',', array_fill(0, count($ids), '?'));
            $stmtIt = $pdo->prepare("
                SELECT ti.*, p.nama AS produk_nama
                FROM transaction_items ti
                LEFT JOIN products p ON p.id = ti.product_id
                WHERE ti.transaction_id IN ($ph)
                ORDER BY ti.id ASC
            ");
            $stmtIt->execute($ids);
            $itemsMap = [];
            foreach ($stmtIt->fetchAll(PDO::FETCH_ASSOC) as $it) {
                $tid = (int)$it['transaction_id'];
                $itemsMap[$tid][] = [
                    'nama' => !empty($it['catatan_varian'])
                        ? ($it['produk_nama'] . ' [Warna: ' . $it['catatan_varian'] . ']')
                        : ($it['produk_nama'] ?? ('Produk #' . $it['product_id'])),
                    'qty' => (float)$it['qty'],
                    'harga' => (int)$it['harga'],
                    'satuan' => $it['satuan']
                ];
            }

            $resultOrders = [];
            foreach ($matched as $m) {
                $tid = (int)$m['id'];
                $resultOrders[] = [
                    'id' => $tid,
                    'nota_no' => $m['nota_no'],
                    'pelanggan' => $m['pelanggan'],
                    'no_hp_pembeli' => !empty($m['no_hp_pembeli']) ? $m['no_hp_pembeli'] : ($m['no_hp'] ?? ''),
                    'metode_pengambilan' => $m['metode_pengambilan'] ?? 'ambil_toko',
                    'alamat_pengiriman' => !empty($m['alamat_pengiriman']) ? $m['alamat_pengiriman'] : ($m['alamat_kirim'] ?? ''),
                    'metode_pembayaran' => $m['metode_pembayaran'],
                    'catatan_pembeli' => $m['catatan_pembeli'] ?? '',
                    'subtotal' => (int)$m['subtotal'],
                    'tax' => (int)$m['tax'],
                    'total' => (int)$m['total'],
                    'status_pesanan' => $m['status_pesanan'] ?? 'menunggu_konfirmasi',
                    'payment_status' => $m['payment_status'] ?? 'unpaid',
                    'snap_token' => $m['snap_token'] ?? null,
                    'tanggal' => date('d/m/Y H:i', strtotime($m['created_at'])),
                    'items' => $itemsMap[$tid] ?? []
                ];
            }

            echo json_encode([
                'status' => 'success',
                'orders' => $resultOrders
            ]);
            break;

        case 'get_online_orders':
            $orders = fetchOnlineOrders($pdo);
            $pendingCount = 0;
            foreach ($orders as $o) {
                if ($o['status_pesanan'] === 'menunggu_konfirmasi') $pendingCount++;
            }
            echo json_encode([
                'status' => 'success',
                'orders' => $orders,
                'pending_count' => $pendingCount
            ]);
            break;

        case 'update_order_status':
            $txId = (int)($input['transaction_id'] ?? 0);
            $newStatus = trim($input['status_pesanan'] ?? '');
            $validStatuses = ['menunggu_konfirmasi', 'diproses', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan'];

            if ($txId <= 0 || !in_array($newStatus, $validStatuses)) {
                throw new Exception('Parameter pembaruan status pesanan tidak valid!');
            }

            $pdo->beginTransaction();

            $stmtTx = $pdo->prepare("SELECT * FROM transactions WHERE id = ? FOR UPDATE");
            $stmtTx->execute([$txId]);
            $tx = $stmtTx->fetch();

            if (!$tx || ($tx['jenis_order'] ?? 'offline_pos') !== 'online_customer') {
                throw new Exception('Pesanan online tidak ditemukan!');
            }

            $oldStatus = $tx['status_pesanan'] ?? 'menunggu_konfirmasi';
            if ($oldStatus === 'dibatalkan') {
                throw new Exception("Pesanan #{$tx['nota_no']} sudah dibatalkan dan tidak dapat diubah lagi.");
            }
            if ($oldStatus === 'selesai' && $newStatus !== 'selesai') {
                throw new Exception("Pesanan #{$tx['nota_no']} sudah selesai & tercatat di jurnal. Gunakan menu Void/Retur (Owner/Admin) jika perlu pembatalan.");
            }

            $extraLog = '';

            if ($newStatus === 'dibatalkan') {
                // Kembalikan stok yang telah direservasi saat order dibuat
                $stmtItems = $pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = ?");
                $stmtItems->execute([$txId]);
                $stmtRestore = $pdo->prepare("UPDATE products SET stok = ROUND(stok + ?, 2) WHERE id = ?");
                foreach ($stmtItems->fetchAll(PDO::FETCH_ASSOC) as $it) {
                    $stmtRestore->execute([(float)$it['qty'], (int)$it['product_id']]);
                }

                $stmtUpd = $pdo->prepare("
                    UPDATE transactions
                    SET status_pesanan = 'dibatalkan',
                        status_transaksi = 'void',
                        catatan_void = ?
                    WHERE id = ?
                ");
                $stmtUpd->execute(["Pesanan online dibatalkan oleh {$_SESSION['nama']}", $txId]);
                $extraLog = ' (Stok material dikembalikan ke gudang)';
            } elseif ($newStatus === 'selesai') {
                // Tandai lunas & diambil penuh
                $stmtUpd = $pdo->prepare("
                    UPDATE transactions
                    SET status_pesanan = 'selesai',
                        status_pengiriman = 'selesai',
                        bayar = total,
                        user_id = COALESCE(user_id, ?)
                    WHERE id = ?
                ");
                $stmtUpd->execute([(int)$_SESSION['user_id'], $txId]);

                $stmtUpdItems = $pdo->prepare("UPDATE transaction_items SET qty_diambil = qty WHERE transaction_id = ?");
                $stmtUpdItems->execute([$txId]);

                // Catat Jurnal Akuntansi Double-Entry (Kas/Pendapatan + HPP/Persediaan) jika belum pernah dicatat
                $stmtCheckJrn = $pdo->prepare("SELECT COUNT(*) FROM jurnal WHERE transaction_id = ?");
                $stmtCheckJrn->execute([$txId]);
                if ((int)$stmtCheckJrn->fetchColumn() === 0) {
                    $dateStr = date('Y-m-d');
                    $jrnId1 = "JRN-" . rand(1000, 9999);
                    $jrnId2 = "JRN-" . rand(1000, 9999);
                    $totalVal = (int)$tx['total'];

                    $stmtJrn = $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $descSales = "Penjualan Online [Pelanggan: {$tx['pelanggan']}, Metode: {$tx['metode_pembayaran']}] - Order #{$tx['nota_no']}";
                    $stmtJrn->execute([$jrnId1, $txId, $dateStr, '111', 'Kas Toko', $totalVal, 0, $descSales]);
                    $stmtJrn->execute([$jrnId1, $txId, $dateStr, '411', 'Pendapatan Penjualan', 0, $totalVal, $descSales]);

                    // Hitung HPP aktual berdasarkan products.harga_modal
                    $stmtHpp = $pdo->prepare("
                        SELECT SUM(ti.qty * COALESCE(p.harga_modal, 0))
                        FROM transaction_items ti
                        LEFT JOIN products p ON p.id = ti.product_id
                        WHERE ti.transaction_id = ?
                    ");
                    $stmtHpp->execute([$txId]);
                    $totalHpp = (int)round((float)$stmtHpp->fetchColumn());
                    if ($totalHpp > 0) {
                        $descHpp = "Pelepasan HPP Material Online - Order #{$tx['nota_no']}";
                        $stmtJrn->execute([$jrnId2, $txId, $dateStr, '511', 'HPP (Beban Pokok Penjualan)', $totalHpp, 0, $descHpp]);
                        $stmtJrn->execute([$jrnId2, $txId, $dateStr, '113', 'Persediaan Barang', 0, $totalHpp, $descHpp]);
                    }
                    $extraLog = ' (Jurnal Penjualan & HPP otomatis tercatat)';
                }
            } else {
                $stmtUpd = $pdo->prepare("
                    UPDATE transactions
                    SET status_pesanan = ?,
                        user_id = COALESCE(user_id, ?)
                    WHERE id = ?
                ");
                $stmtUpd->execute([$newStatus, (int)$_SESSION['user_id'], $txId]);
            }

            $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user, aksi, tipe) VALUES (?, ?, ?)");
            $stmtLog->execute([
                $_SESSION['nama'],
                "Memperbarui status Pesanan Online #{$tx['nota_no']} ({$tx['pelanggan']}): {$oldStatus} → {$newStatus}{$extraLog}",
                $newStatus === 'dibatalkan' ? 'warning' : 'sukses'
            ]);

            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => "Status Pesanan #{$tx['nota_no']} berhasil diubah menjadi " . strtoupper(str_replace('_', ' ', $newStatus)) . "!",
                'orders' => fetchOnlineOrders($pdo),
                'state' => getGlobalState($pdo)
            ]);
            break;

        // =========================================================================
        // TAHAP 7: VERIFIKASI STATUS & WEBHOOK PEMBAYARAN QRIS MIDTRANS SANDBOX
        // =========================================================================
        case 'check_midtrans_status':
            $orderId = trim($_GET['order_id'] ?? $input['order_id'] ?? '');
            if (empty($orderId)) {
                throw new Exception('Nomor Order / Nota (order_id) wajib diisi untuk mengecek status Midtrans.');
            }

            $pdo->beginTransaction();
            $stmtTx = $pdo->prepare("SELECT * FROM transactions WHERE nota_no = ? FOR UPDATE");
            $stmtTx->execute([$orderId]);
            $tx = $stmtTx->fetch();

            if (!$tx) {
                throw new Exception("Transaksi #{$orderId} tidak ditemukan.");
            }

            $midRes = midtransCheckTransactionStatus($orderId);
            $midStatus = $midRes['transaction_status'] ?? 'pending';
            $midTxId = $midRes['transaction_id'] ?? null;
            $fraudStatus = $midRes['fraud_status'] ?? 'accept';

            $newPayStatus = applyMidtransPaymentStatus($pdo, $tx, $midStatus, $midTxId, $fraudStatus);
            $pdo->commit();

            $stmtFresh = $pdo->prepare("SELECT status_pesanan, payment_status FROM transactions WHERE id = ?");
            $stmtFresh->execute([(int)$tx['id']]);
            $fresh = $stmtFresh->fetch();

            $resp = [
                'status' => 'success',
                'order_id' => $orderId,
                'midtrans_status' => $midStatus,
                'payment_status' => $fresh['payment_status'] ?? $newPayStatus,
                'status_pesanan' => $fresh['status_pesanan'] ?? ($tx['status_pesanan'] ?? 'selesai'),
                'message' => $newPayStatus === 'paid'
                    ? "Pembayaran QRIS #{$orderId} LUNAS terverifikasi Midtrans!"
                    : ($newPayStatus === 'pending'
                        ? "Pembayaran QRIS #{$orderId} masih menunggu penyelesaian di Midtrans ({$midStatus})."
                        : "Pembayaran QRIS #{$orderId} berstatus {$midStatus}.")
            ];

            if (isset($_SESSION['user_id'])) {
                $resp['state'] = getGlobalState($pdo);
            }

            echo json_encode($resp);
            break;

        case 'midtrans_notification':
            $rawNotif = json_decode(file_get_contents('php://input'), true);
            if (!is_array($rawNotif) || empty($rawNotif['order_id'])) {
                throw new Exception('Payload notifikasi Midtrans tidak valid.');
            }

            $orderId = (string)$rawNotif['order_id'];
            $statusCode = (string)($rawNotif['status_code'] ?? '');
            $grossAmount = (string)($rawNotif['gross_amount'] ?? '');
            $sigKey = (string)($rawNotif['signature_key'] ?? '');
            $midStatus = (string)($rawNotif['transaction_status'] ?? 'pending');
            $midTxId = $rawNotif['transaction_id'] ?? null;
            $fraudStatus = (string)($rawNotif['fraud_status'] ?? 'accept');

            if (!midtransVerifySignature($orderId, $statusCode, $grossAmount, $sigKey)) {
                http_response_code(403);
                throw new Exception('Signature Midtrans tidak valid!');
            }

            $pdo->beginTransaction();
            $stmtTx = $pdo->prepare("SELECT * FROM transactions WHERE nota_no = ? FOR UPDATE");
            $stmtTx->execute([$orderId]);
            $tx = $stmtTx->fetch();

            if ($tx) {
                applyMidtransPaymentStatus($pdo, $tx, $midStatus, $midTxId, $fraudStatus);
            }
            $pdo->commit();

            echo json_encode([
                'status' => 'success',
                'message' => 'Notifikasi Midtrans berhasil diproses.'
            ]);
            break;

        default:
            throw new Exception('Aksi API tidak dikenali!');
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
