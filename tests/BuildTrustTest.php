<?php

declare(strict_types=1);

namespace Tests;

use PDO;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * White-Box & Integration Test Suite untuk BuildTrust POS (PHPUnit 13.5).
 *
 * Seluruh pengujian bersifat non-destruktif terhadap database produksi `db_buildtrust_pos`:
 * - Pengujian endpoint `api.php` berjalan terisolasi via #[RunInSeparateProcess] sehingga
 *   helper, session, dan code coverage tercatat akurat tanpa memodifikasi kode utama.
 * - Pengujian manipulasi stok & grosir menggunakan transaksi PDO yang di-rollBack penuh.
 * - Pengujian `chat_api.php` (yang memanggil exit;) dijalankan via subprocess PHP CLI.
 */
final class BuildTrustTest extends TestCase
{
    private const PROJECT_ROOT = __DIR__ . '/..';

    /**
     * Helper membuat koneksi PDO ke database BuildTrust POS (port 3307) melalui db.php.
     */
    private function createPdoConnection(): PDO
    {
        $pdo = null;
        require self::PROJECT_ROOT . '/db.php';
        $this->assertInstanceOf(PDO::class, $pdo, 'File db.php harus menginisialisasi instance PDO.');
        return $pdo;
    }

    /**
     * Helper menyiapkan sesi PHP terisolasi sebelum `api.php` memanggil `session_start()`.
     * Memanggil session_write_close() agar `session_start()` di dalam api.php tidak menimbulkan Notice.
     *
     * @param array<string, mixed> $sessionData
     */
    private function prepareSession(array $sessionData): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $sid = 'btwhitebox' . bin2hex(random_bytes(8));
        session_id($sid);
        @session_start();
        $_SESSION = $sessionData;
        session_write_close();
    }

    /**
     * Helper mengeksekusi `api.php` secara langsung di dalam proses terisolasi
     * dan mengembalikan hasil decode JSON.
     *
     * @param array<string, mixed> $getParams
     * @param array<string, mixed> $postParams
     * @param array<string, mixed>|null $sessionData
     * @return array<string, mixed>
     */
    private function invokeApi(
        string $method,
        array $getParams = [],
        array $postParams = [],
        ?array $sessionData = null
    ): array {
        chdir(self::PROJECT_ROOT);

        $_SERVER['REQUEST_METHOD'] = strtoupper($method);
        $_SERVER['CONTENT_TYPE'] = 'application/x-www-form-urlencoded';
        $_GET = $getParams;
        $_POST = $postParams;
        $_FILES = [];

        ob_start();
        try {
            if ($sessionData !== null) {
                $this->prepareSession($sessionData);
            }
            include self::PROJECT_ROOT . '/api.php';
            $rawOutput = (string)ob_get_clean();
        } finally {
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION = [];
                @session_destroy();
            }
        }

        $decoded = json_decode($rawOutput, true);
        $this->assertIsArray(
            $decoded,
            'Output api.php harus berupa JSON valid. Raw output: ' . $rawOutput
        );

        return $decoded;
    }

    /**
     * Helper mengeksekusi `chat_api.php` melalui subprocess PHP CLI terisolasi
     * (karena chat_api.php memanggil `exit;` di setiap cabang action).
     *
     * @param array<string, string|int> $queryParams
     * @param array<string, mixed>|null $jsonBody
     * @return array<string, mixed>
     */
    private function invokeChatApi(
        string $method,
        array $queryParams = [],
        ?array $jsonBody = null
    ): array {
        $chatApiPath = realpath(self::PROJECT_ROOT . '/chat_api.php');
        $this->assertNotFalse($chatApiPath, 'File chat_api.php tidak ditemukan.');

        $bootstrap = sprintf(
            '$_SERVER["REQUEST_METHOD"] = %s; $_GET = %s; $_POST = []; chdir(%s); require %s;',
            var_export(strtoupper($method), true),
            var_export($queryParams, true),
            var_export(dirname($chatApiPath), true),
            var_export($chatApiPath, true)
        );

        $cmd = [PHP_BINARY, '-r', $bootstrap];
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $proc = proc_open($cmd, $descriptors, $pipes, dirname($chatApiPath));
        $this->assertIsResource($proc, 'Gagal menjalankan subprocess PHP untuk chat_api.php.');

        if ($jsonBody !== null) {
            fwrite($pipes[0], (string)json_encode($jsonBody));
        }
        fclose($pipes[0]);

        $stdout = (string)stream_get_contents($pipes[1]);
        $stderr = (string)stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($proc);

        $decoded = json_decode($stdout, true);
        $this->assertIsArray(
            $decoded,
            "Output chat_api.php harus JSON valid. STDOUT: {$stdout} | STDERR: {$stderr}"
        );

        return $decoded;
    }

    // =========================================================================
    // 1. KONEKSI DATABASE & INTEGRITAS SKEMA TABEL INTI
    // =========================================================================
    public function testDatabaseConnectionAndCoreTablesExist(): void
    {
        $pdo = $this->createPdoConnection();

        $dbName = (string)$pdo->query('SELECT DATABASE()')->fetchColumn();
        $this->assertSame('db_buildtrust_pos', $dbName);

        $expectedTables = [
            'products',
            'harga_grosir',
            'users',
            'transactions',
            'transaction_items',
            'jurnal',
            'kasir_shifts',
            'activity_logs',
            'chat_rooms',
            'chat_messages',
        ];

        $stmt = $pdo->query('SHOW TABLES');
        $actualTables = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($expectedTables as $table) {
            $this->assertContains($table, $actualTables, "Tabel inti `{$table}` wajib ada di db_buildtrust_pos.");
        }

        // Pastikan kolom `gambar` (Tahap 5) tersedia pada tabel `products`
        $cols = $pdo->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN);
        $this->assertContains('gambar', $cols, 'Kolom `products.gambar` wajib tersedia.');
    }

    // =========================================================================
    // 2. KATALOG PUBLIK: 74 PRODUK, 13 KATEGORI & FOTO VALID
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPublicCatalogReturns74ProductsAnd13Categories(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_public_products']);

        $this->assertSame('success', $res['status']);
        $this->assertArrayHasKey('products', $res);
        $this->assertArrayHasKey('categories', $res);

        $this->assertGreaterThanOrEqual(
            74,
            count($res['products']),
            'Katalog publik harus memuat minimal 74 produk bahan bangunan aktif.'
        );
        $this->assertCount(
            13,
            $res['categories'],
            'Katalog publik harus mencakup tepat 13 kategori bahan bangunan.'
        );

        $expectedCategories = [
            'Alat Bangunan',
            'Atap & Plafon',
            'Besi',
            'Cat',
            'Kaca & Aluminium',
            'Kayu',
            'Kelistrikan',
            'Keramik & Lantai',
            'Perekat & Chemical',
            'Pintu & Sanitasi',
            'Pipa',
            'Safety & K3',
            'Semen',
        ];
        foreach ($expectedCategories as $cat) {
            $this->assertContains($cat, $res['categories'], "Kategori `{$cat}` tidak ditemukan di katalog.");
        }

        // Pastikan struktur data produk & harga positif
        $sample = $res['products'][0];
        $this->assertArrayHasKey('id', $sample);
        $this->assertArrayHasKey('nama', $sample);
        $this->assertArrayHasKey('harga', $sample);
        $this->assertArrayHasKey('stok', $sample);
        $this->assertArrayHasKey('gambar', $sample);
        $this->assertArrayHasKey('grosir', $sample);
        $this->assertGreaterThan(0, $sample['harga']);
        $this->assertGreaterThan(0, $sample['stok']);
    }

    // =========================================================================
    // 3. WHITE-BOX HELPER: formatRupiah() & parseConversionFactor()
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testHelperFormatRupiahAndParseConversionFactor(): void
    {
        // Muat api.php dengan action publik ringan agar semua helper terdefinisi
        $res = $this->invokeApi('GET', ['action' => 'get_user']);
        $this->assertSame('error', $res['status']);
        $this->assertSame('not_logged_in', $res['message']);

        // Uji fungsi formatRupiah()
        $this->assertSame('Rp 0', \formatRupiah(0));
        $this->assertSame('Rp 68.000', \formatRupiah(68000));
        $this->assertSame('Rp 15.000.000', \formatRupiah(15000000));

        // Uji fungsi parseConversionFactor() untuk konversi satuan bangunan
        $semen = ['satuan' => 'Sak', 'konversi' => '1 Sak = 40 Kg'];
        $this->assertSame(1.0, \parseConversionFactor($semen, 'Sak'));
        $this->assertSame(40.0, \parseConversionFactor($semen, 'Kg'));

        $cat = ['satuan' => 'Pail', 'konversi' => '1 Pail = 2.5 Liter'];
        $this->assertSame(2.5, \parseConversionFactor($cat, 'Liter'));

        $tanpaKonversi = ['satuan' => 'Pcs', 'konversi' => ''];
        $this->assertSame(1.0, \parseConversionFactor($tanpaKonversi, 'Unit'));
    }

    // =========================================================================
    // 4. WHITE-BOX KONFIGURASI MIDTRANS & VERIFIKASI SIGNATURE SHA-512
    // =========================================================================
    public function testMidtransConfigAndSignatureVerification(): void
    {
        require_once self::PROJECT_ROOT . '/midtrans_config.php';

        $this->assertFalse(MIDTRANS_IS_PRODUCTION, 'Environment Midtrans harus Sandbox (isProduction = false).');
        $this->assertStringContainsString('sandbox', MIDTRANS_SNAP_JS_URL);
        $this->assertNotEmpty(MIDTRANS_CLIENT_KEY);
        $this->assertNotEmpty(MIDTRANS_SERVER_KEY);

        $orderId = 'ORD-TEST-001';
        $statusCode = '200';
        $grossAmount = '150000.00';
        $validSig = hash('sha512', $orderId . $statusCode . $grossAmount . MIDTRANS_SERVER_KEY);

        $this->assertTrue(\midtransVerifySignature($orderId, $statusCode, $grossAmount, $validSig));
        $this->assertFalse(\midtransVerifySignature($orderId, $statusCode, '999999.00', $validSig));
        $this->assertFalse(\midtransVerifySignature($orderId, $statusCode, $grossAmount, 'invalid-signature'));
    }

    // =========================================================================
    // 5. VALIDASI CRUD TAMBAH PRODUK (MENOLAK HARGA <= 0 & DATA KOSONG)
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testAddProductValidationRejectsInvalidInput(): void
    {
        $ownerSession = [
            'user_id' => 3,
            'username' => 'owner',
            'nama' => 'Kelompok 28 (Owner)',
            'role' => 'owner',
        ];

        $res = $this->invokeApi(
            'POST',
            ['action' => 'add_product'],
            [
                'nama' => 'Produk Uji Invalid',
                'merk' => 'TestBrand',
                'kategori' => 'Semen',
                'harga' => 0,
                'harga_modal' => -5000,
                'satuan' => 'Sak',
                'stok' => -1,
                'minStok' => 5,
            ],
            $ownerSession
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak valid', strtolower($res['message']));
    }

    // =========================================================================
    // 6. VALIDASI CRUD UPDATE PRODUK (MENOLAK ID TIDAK DITEMUKAN)
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateProductValidationRejectsNonExistentProduct(): void
    {
        $adminSession = [
            'user_id' => 1,
            'username' => 'admin',
            'nama' => 'Kayla Aura (Admin)',
            'role' => 'admin',
        ];

        $res = $this->invokeApi(
            'POST',
            ['action' => 'update_product'],
            [
                'id' => 999999,
                'nama' => 'Material Tidak Ada',
                'merk' => 'Tes',
                'kategori' => 'Besi',
                'harga' => 50000,
                'harga_modal' => 40000,
                'satuan' => 'Batang',
                'stok' => 10,
                'minStok' => 2,
            ],
            $adminSession
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak ditemukan', strtolower($res['message']));
    }

    // =========================================================================
    // 7. WHITE-BOX VALIDASI UPLOAD GAMBAR PRODUK & PROTEKSI PATH TRAVERSAL
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testProductImageUploadValidationRejectsOversizedAndDisallowedFiles(): void
    {
        // Muat definisi helper dari api.php
        $this->invokeApi('GET', ['action' => 'get_user']);

        // 7a. Tanpa file (UPLOAD_ERR_NO_FILE) harus mengembalikan null
        $_FILES = [
            'gambar' => [
                'name' => '',
                'type' => '',
                'tmp_name' => '',
                'error' => UPLOAD_ERR_NO_FILE,
                'size' => 0,
            ],
        ];
        $this->assertNull(\handleProductImageUpload('gambar'));

        // 7b. Ukuran > 2 MB harus ditolak
        $_FILES['gambar'] = [
            'name' => 'besar.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => 'dummy',
            'error' => UPLOAD_ERR_OK,
            'size' => 3 * 1024 * 1024,
        ];
        $oversizeRejected = false;
        try {
            \handleProductImageUpload('gambar');
        } catch (\Exception $e) {
            $oversizeRejected = str_contains(strtolower($e->getMessage()), '2 mb');
        }
        $this->assertTrue($oversizeRejected, 'Upload gambar > 2 MB wajib ditolak.');

        // 7c. Format berbahaya (.php) harus ditolak
        $_FILES['gambar'] = [
            'name' => 'shell.php',
            'type' => 'application/x-httpd-php',
            'tmp_name' => 'dummy',
            'error' => UPLOAD_ERR_OK,
            'size' => 1024,
        ];
        $extRejected = false;
        try {
            \handleProductImageUpload('gambar');
        } catch (\Exception $e) {
            $extRejected = str_contains(strtolower($e->getMessage()), 'format gambar tidak didukung');
        }
        $this->assertTrue($extRejected, 'Upload file non-gambar (.php) wajib ditolak.');

        // 7d. deleteOldProductImage() wajib memblokir path traversal di luar uploads/products/
        \deleteOldProductImage('uploads/products/../../api.php');
        $this->assertFileExists(self::PROJECT_ROOT . '/api.php', 'Proteksi path traversal harus melindungi file inti.');
    }

    // =========================================================================
    // 8. HAK AKSES ROLE: KASIR DILARANG MENGAKSES AKSI OWNER/ADMIN
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRoleAuthorizationBlocksKasirFromOwnerAdminActions(): void
    {
        $kasirSession = [
            'user_id' => 2,
            'username' => 'kasir',
            'nama' => 'Amirah Fauziyyah (Kasir)',
            'role' => 'kasir',
        ];

        $res = $this->invokeApi(
            'POST',
            ['action' => 'add_product'],
            ['nama' => 'Test Unauthorized'],
            $kasirSession
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('akses ditolak', strtolower($res['message']));
    }

    // =========================================================================
    // 9. HAK AKSES ROLE: ADMIN DILARANG MEMPROSES CHECKOUT KASIR
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRoleAuthorizationBlocksAdminFromKasirCheckout(): void
    {
        $adminSession = [
            'user_id' => 1,
            'username' => 'admin',
            'nama' => 'Kayla Aura (Admin)',
            'role' => 'admin',
        ];

        $res = $this->invokeApi(
            'POST',
            ['action' => 'checkout'],
            ['cart' => []],
            $adminSession
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('hanya owner atau kasir', strtolower($res['message']));
    }

    // =========================================================================
    // 10. KEAMANAN REGISTRASI PUBLIK: TOLAK ESKALASI ROLE KE OWNER/ADMIN
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPublicRegisterBlocksOwnerRoleEscalation(): void
    {
        $res = $this->invokeApi(
            'POST',
            ['action' => 'register'],
            [
                'username' => 'hacker_test_' . time(),
                'password' => 'secret123',
                'nama' => 'Test Escalation',
                'role' => 'owner',
            ]
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('hanya diizinkan untuk peran kasir', strtolower($res['message']));
    }

    // =========================================================================
    // 11. VALIDASI CHECKOUT KASIR: MENOLAK KERANJANG KOSONG
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckoutRejectsEmptyCart(): void
    {
        $kasirSession = [
            'user_id' => 2,
            'username' => 'kasir',
            'nama' => 'Amirah Fauziyyah (Kasir)',
            'role' => 'kasir',
        ];

        $res = $this->invokeApi(
            'POST',
            ['action' => 'checkout'],
            [
                'pelanggan' => 'Pelanggan Uji',
                'metode' => 'Tunai',
                'cart' => [],
                'bayar' => 0,
            ],
            $kasirSession
        );

        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('keranjang belanja kosong', strtolower($res['message']));
    }

    // =========================================================================
    // 12. VALIDASI ORDER ONLINE: MENOLAK QTY MELEBIHI STOK & ALAMAT KOSONG
    // =========================================================================
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOnlineOrderRejectsMissingAddressAndInsufficientStock(): void
    {
        // 12a. Kirim ke alamat tanpa alamat lengkap wajib ditolak
        $resNoAddr = $this->invokeApi(
            'POST',
            ['action' => 'create_online_order'],
            [
                'nama_pembeli' => 'Budi Uji',
                'no_hp' => '081234567890',
                'metode_pengambilan' => 'kirim_alamat',
                'alamat' => '',
                'metode_pembayaran' => 'Bayar di Toko / COD',
                'cart' => [['productId' => 1, 'qty' => 1]],
            ]
        );
        $this->assertSame('error', $resNoAddr['status']);
        $this->assertStringContainsString('alamat', strtolower($resNoAddr['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOnlineOrderRejectsQuantityExceedingStock(): void
    {
        $resOverStock = $this->invokeApi(
            'POST',
            ['action' => 'create_online_order'],
            [
                'nama_pembeli' => 'Budi Uji',
                'no_hp' => '081234567890',
                'metode_pengambilan' => 'ambil_toko',
                'metode_pembayaran' => 'Bayar di Toko / COD',
                'cart' => [['productId' => 1, 'qty' => 999999]],
            ]
        );

        $this->assertSame('error', $resOverStock['status']);
        $this->assertStringContainsString('tidak mencukupi', strtolower($resOverStock['message']));
    }

    // =========================================================================
    // 13. MANAJEMEN STOK DESIMAL & HARGA GROSIR BERTINGKAT (ROLLBACK SAFE)
    // =========================================================================
    public function testDecimalStockManagementAndWholesaleTierSelection(): void
    {
        $pdo = $this->createPdoConnection();

        $pdo->beginTransaction();
        try {
            // Ambil 1 produk yang memiliki aturan harga grosir
            $row = $pdo->query("
                SELECT p.id, p.nama, p.harga, p.stok, g.min_qty, g.harga_satuan
                FROM products p
                INNER JOIN harga_grosir g ON g.produk_id = p.id
                WHERE p.stok >= 1
                ORDER BY p.id ASC, g.min_qty ASC
                LIMIT 1
            ")->fetch();

            $this->assertIsArray($row, 'Harus tersedia minimal 1 produk dengan aturan harga_grosir.');

            $prodId = (int)$row['id'];
            $initialStock = (float)$row['stok'];
            $normalPrice = (float)$row['harga'];
            $minQty = (float)$row['min_qty'];

            // Simulasi pengurangan stok desimal (0.50) seperti pembelian eceran
            $expectedStock = round($initialStock - 0.50, 2);
            $stmtDec = $pdo->prepare('UPDATE products SET stok = ROUND(stok - ?, 2) WHERE id = ?');
            $stmtDec->execute([0.50, $prodId]);

            $stmtCheck = $pdo->prepare('SELECT stok FROM products WHERE id = ?');
            $stmtCheck->execute([$prodId]);
            $afterStock = round((float)$stmtCheck->fetchColumn(), 2);
            $this->assertSame($expectedStock, $afterStock, 'Pengurangan stok desimal 0.50 harus presisi.');

            // Verifikasi query pemilihan tier harga grosir tertinggi yang terpenuhi
            $stmtTier = $pdo->prepare('SELECT harga_satuan FROM harga_grosir WHERE produk_id = ? AND min_qty <= ? ORDER BY min_qty DESC LIMIT 1');
            $stmtTier->execute([$prodId, $minQty]);
            $wholesalePrice = (float)$stmtTier->fetchColumn();

            $this->assertGreaterThan(0, $wholesalePrice);
            $this->assertLessThan($normalPrice, $wholesalePrice, 'Harga grosir harus lebih murah dari harga jual normal.');
        } finally {
            // Pastikan tidak mengubah data produksi sama sekali
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    // =========================================================================
    // 14. CHAT API: LIST ROOMS, GET MESSAGES & VALIDASI PESAN KOSONG
    // =========================================================================
    public function testChatApiListRoomsGetMessagesAndValidation(): void
    {
        // 14a. Ambil daftar room chat
        $roomsRes = $this->invokeChatApi('GET', ['action' => 'list_rooms']);
        $this->assertTrue($roomsRes['ok'] ?? false, 'chat_api.php?action=list_rooms harus mengembalikan ok=true.');
        $this->assertArrayHasKey('rooms', $roomsRes);
        $this->assertNotEmpty($roomsRes['rooms'], 'Minimal harus ada 1 room di tabel chat_rooms.');

        $firstRoomId = (int)$roomsRes['rooms'][0]['id'];

        // 14b. Ambil pesan pada room pertama
        $msgRes = $this->invokeChatApi('GET', ['action' => 'get_messages', 'room_id' => $firstRoomId]);
        $this->assertTrue($msgRes['ok'] ?? false, 'chat_api.php?action=get_messages harus mengembalikan ok=true.');
        $this->assertArrayHasKey('messages', $msgRes);
        $this->assertIsArray($msgRes['messages']);

        // 14c. Validasi kirim pesan kosong wajib ditolak (non-destruktif, tidak insert ke DB)
        $emptyRes = $this->invokeChatApi('POST', ['action' => 'send_message'], [
            'room_id' => $firstRoomId,
            'sender_name' => 'UnitTester',
            'sender_role' => 'customer',
            'message' => '   ',
        ]);
        $this->assertFalse($emptyRes['ok'] ?? true, 'Pesan kosong wajib ditolak oleh chat_api.php.');
        $this->assertStringContainsString('tidak boleh kosong', strtolower((string)($emptyRes['error'] ?? '')));

        // 14d. Action tidak dikenali wajib ditolak
        $unknownRes = $this->invokeChatApi('GET', ['action' => 'unknown_xyz']);
        $this->assertFalse($unknownRes['ok'] ?? true);
        $this->assertStringContainsString('tidak dikenali', strtolower((string)($unknownRes['error'] ?? '')));
    }
}
