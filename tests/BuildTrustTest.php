<?php

declare(strict_types=1);

namespace Tests;

use PDO;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * Stream wrapper sementara untuk menyuntikkan payload JSON ke `php://input`
 * saat menguji endpoint yang membaca `file_get_contents('php://input')`
 * (seperti `create_supplier`, `update_supplier`, dan `midtrans_notification`).
 */
final class MockPhpInputStream
{
    public static string $content = '';
    private int $position = 0;

    /** @var resource|null */
    public $context = null;

    public function stream_open(string $path, string $mode, int $options, ?string &$openedPath): bool
    {
        $this->position = 0;
        return true;
    }

    public function stream_read(int $count): string
    {
        $chunk = substr(self::$content, $this->position, $count);
        $this->position += strlen($chunk);
        return $chunk;
    }

    public function stream_eof(): bool
    {
        return $this->position >= strlen(self::$content);
    }

    /** @return array<string, int> */
    public function stream_stat(): array
    {
        return ['size' => strlen(self::$content)];
    }
}

/**
 * White-Box & Integration Test Suite untuk BuildTrust POS (PHPUnit 13.5).
 *
 * Prinsip isolasi & keamanan data produksi:
 * - Setiap method yang memanggil `invokeApi()` memakai #[RunInSeparateProcess] + #[PreserveGlobalState(false)]
 *   dan hanya memanggil `invokeApi()` 1 kali per method agar tidak terjadi redeclare function / PDO state leak.
 * - Setiap data uji (user, produk, grosir, supplier, shift, transaksi, titipan, jurnal, log)
 *   dibersihkan penuh di blok `finally` atau memakai transaksi rollback.
 */
final class BuildTrustTest extends TestCase
{
    private const PROJECT_ROOT = __DIR__ . '/..';

    /**
     * @return array<string, mixed>
     */
    private function ownerSession(): array
    {
        return [
            'user_id' => 3,
            'username' => 'owner',
            'nama' => 'Kelompok 28 (Owner)',
            'role' => 'owner',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function adminSession(): array
    {
        return [
            'user_id' => 1,
            'username' => 'admin',
            'nama' => 'Kayla Aura (Admin)',
            'role' => 'admin',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function kasirSession(): array
    {
        return [
            'user_id' => 2,
            'username' => 'kasir',
            'nama' => 'Amirah Fauziyyah (Kasir)',
            'role' => 'kasir',
        ];
    }

    private function createPdoConnection(): PDO
    {
        $pdo = null;
        require self::PROJECT_ROOT . '/db.php';
        $this->assertInstanceOf(PDO::class, $pdo, 'File db.php harus menginisialisasi instance PDO.');
        return $pdo;
    }

    /**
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
     * Mengeksekusi `api.php` tepat 1 kali di dalam proses terisolasi.
     * Jika `$rawJsonBody` diisi, `php://input` akan diisi dengan JSON tersebut.
     *
     * @param array<string, mixed> $getParams
     * @param array<string, mixed> $postParams
     * @param array<string, mixed>|null $sessionData
     * @param array<string, mixed>|null $rawJsonBody
     * @return array<string, mixed>
     */
    private function invokeApi(
        string $method,
        array $getParams = [],
        array $postParams = [],
        ?array $sessionData = null,
        ?array $rawJsonBody = null
    ): array {
        chdir(self::PROJECT_ROOT);

        $_SERVER['REQUEST_METHOD'] = strtoupper($method);
        $_SERVER['CONTENT_TYPE'] = $rawJsonBody !== null
            ? 'application/json'
            : 'application/x-www-form-urlencoded';
        $_GET = $getParams;
        $_POST = $postParams;
        $_FILES = [];

        $pdo = $this->createPdoConnection();
        $wrapperActive = false;
        ob_start();
        try {
            if ($sessionData !== null) {
                $this->prepareSession($sessionData);
            }
            if ($rawJsonBody !== null) {
                MockPhpInputStream::$content = (string)json_encode($rawJsonBody);
                stream_wrapper_unregister('php');
                stream_wrapper_register('php', MockPhpInputStream::class);
                $wrapperActive = true;
            }

            include self::PROJECT_ROOT . '/api.php';
            $rawOutput = (string)ob_get_clean();
        } finally {
            if ($wrapperActive) {
                stream_wrapper_restore('php');
                MockPhpInputStream::$content = '';
            }
            if (ob_get_level() > 0 && !isset($rawOutput)) {
                ob_end_clean();
            }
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
     * Mengeksekusi `chat_api.php` via subprocess PHP CLI terisolasi (karena chat_api.php memakai exit;).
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

    /**
     * Helper membuat produk uji sementara langsung via PDO (untuk isolasi test stok/checkout/order).
     */
    private function seedTempProduct(PDO $pdo, string $suffix, float $stok = 100.0, int $harga = 50000, float $modal = 35000.0): int
    {
        $stmt = $pdo->prepare(
            "INSERT INTO products (nama, barcode, merk, kategori, purchase_price, harga, harga_modal, satuan, stok, min_stok, konversi)
             VALUES (?, ?, 'MerkUT', 'Semen', ?, ?, ?, 'Sak', ?, 10.00, '1 Sak = 40 Kg')"
        );
        $stmt->execute([
            'Produk UT ' . $suffix,
            'UTBC' . $suffix,
            $modal,
            $harga,
            $modal,
            $stok,
        ]);
        return (int)$pdo->lastInsertId();
    }

    /**
     * Helper membuat user uji sementara langsung via PDO.
     */
    private function seedTempUser(PDO $pdo, string $username, string $plainPassword, string $role = 'kasir', string $nama = 'User UT'): int
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $hash, $nama, $role]);
        return (int)$pdo->lastInsertId();
    }

    // =========================================================================
    // A. KONEKSI DB, KATALOG 74 PRODUK & 13 KATEGORI, HELPER, MIDTRANS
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
        $actualTables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($expectedTables as $table) {
            $this->assertContains($table, $actualTables, "Tabel `{$table}` wajib tersedia.");
        }

        $cols = $pdo->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN);
        $this->assertContains('gambar', $cols);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPublicCatalogReturns74ProductsAnd13Categories(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_public_products']);

        $this->assertSame('success', $res['status']);
        $this->assertGreaterThanOrEqual(74, count($res['products']));
        $this->assertCount(13, $res['categories']);

        $expectedCategories = [
            'Alat Bangunan', 'Atap & Plafon', 'Besi', 'Cat', 'Kaca & Aluminium',
            'Kayu', 'Kelistrikan', 'Keramik & Lantai', 'Perekat & Chemical',
            'Pintu & Sanitasi', 'Pipa', 'Safety & K3', 'Semen',
        ];
        foreach ($expectedCategories as $cat) {
            $this->assertContains($cat, $res['categories']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testHelperFormatRupiahAndParseConversionFactor(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_user']);
        $this->assertSame('error', $res['status']);
        $this->assertSame('not_logged_in', $res['message']);

        $this->assertSame('Rp 0', \formatRupiah(0));
        $this->assertSame('Rp 68.000', \formatRupiah(68000));
        $this->assertSame('Rp 15.000.000', \formatRupiah(15000000));

        $semen = ['satuan' => 'Sak', 'konversi' => '1 Sak = 40 Kg'];
        $this->assertSame(1.0, \parseConversionFactor($semen, 'Sak'));
        $this->assertSame(40.0, \parseConversionFactor($semen, 'Kg'));

        $cat = ['satuan' => 'Pail', 'konversi' => '1 Pail = 2.5 Liter'];
        $this->assertSame(2.5, \parseConversionFactor($cat, 'Liter'));

        $this->assertSame(1.0, \parseConversionFactor(['satuan' => 'Pcs', 'konversi' => ''], 'Unit'));
        $this->assertSame('08123456789', \normalizePhoneDigits('+62 812-345-6789'));
        $this->assertSame('08123456789', \normalizePhoneDigits('628123456789'));

        $snapPayload = \buildMidtransSnapPayload('ORD-UT-1', 150000, 'Pelanggan UT', '08123456789');
        $this->assertSame('ORD-UT-1', $snapPayload['transaction_details']['order_id']);
        $this->assertSame(150000, $snapPayload['transaction_details']['gross_amount']);
    }

    public function testMidtransConfigAndSignatureVerification(): void
    {
        require_once self::PROJECT_ROOT . '/midtrans_config.php';

        $this->assertFalse(MIDTRANS_IS_PRODUCTION);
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

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testApplyMidtransPaymentStatusSettlementAndExpire(): void
    {
        // Muat helper api.php via action ringan
        $this->invokeApi('GET', ['action' => 'get_user']);
        $pdo = $this->createPdoConnection();

        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'md' . $suffix, 50.0, 40000, 25000.0);
        $txPaidId = 0;
        $txExpId = 0;
        $notaPaid = 'ORD-UT-PAID-' . $suffix;
        $notaExp = 'ORD-UT-EXP-' . $suffix;

        try {
            // 1. Buat transaksi online pending untuk skenario settlement (paid)
            $pdo->prepare("
                INSERT INTO transactions (jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, metode_pengambilan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, status_pesanan, payment_status)
                VALUES ('online_customer', ?, 'UT Midtrans Paid', 'UT Midtrans Paid', '081200001111', 'ambil_toko', 'QRIS Midtrans', 80000, 0, 8800, 88800, 0, 0, 'selesai', 'titip', 'menunggu_konfirmasi', 'pending')
            ")->execute([$notaPaid]);
            $txPaidId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 2, 0, 40000, 0, 'Sak')")
                ->execute([$txPaidId, $prodId]);

            $txPaidRow = $pdo->query("SELECT * FROM transactions WHERE id = {$txPaidId}")->fetch();
            $stPaid = \applyMidtransPaymentStatus($pdo, $txPaidRow, 'settlement', 'MID-TX-' . $suffix, 'accept');
            $this->assertSame('paid', $stPaid);

            $jrnCount = (int)$pdo->query("SELECT COUNT(*) FROM jurnal WHERE transaction_id = {$txPaidId}")->fetchColumn();
            $this->assertSame(4, $jrnCount, 'Settlement QRIS harus mencatat 4 baris jurnal (Kas, Pendapatan, HPP, Persediaan).');

            // 2. Buat transaksi pending untuk skenario expire (kembalikan stok & batal)
            $pdo->prepare("
                INSERT INTO transactions (jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, metode_pengambilan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, status_pesanan, payment_status)
                VALUES ('online_customer', ?, 'UT Midtrans Exp', 'UT Midtrans Exp', '081200002222', 'ambil_toko', 'QRIS Midtrans', 40000, 0, 4400, 44400, 0, 0, 'selesai', 'titip', 'menunggu_konfirmasi', 'pending')
            ")->execute([$notaExp]);
            $txExpId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 3, 0, 40000, 0, 'Sak')")
                ->execute([$txExpId, $prodId]);

            $txExpRow = $pdo->query("SELECT * FROM transactions WHERE id = {$txExpId}")->fetch();
            $stExp = \applyMidtransPaymentStatus($pdo, $txExpRow, 'expire', 'MID-EXP-' . $suffix, 'accept');
            $this->assertSame('expired', $stExp);

            $newStok = (float)$pdo->query("SELECT stok FROM products WHERE id = {$prodId}")->fetchColumn();
            $this->assertSame(53.0, $newStok, 'Status expire harus mengembalikan 3 Sak ke stok produk.');

            // 3. Uji pending branch
            $stPend = \applyMidtransPaymentStatus($pdo, $txExpRow, 'pending', 'MID-PEND-' . $suffix, 'accept');
            $this->assertSame('pending', $stPend);
        } finally {
            foreach ([$txPaidId, $txExpId] as $tid) {
                if ($tid > 0) {
                    $pdo->prepare('DELETE FROM jurnal WHERE transaction_id = ?')->execute([$tid]);
                    $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$tid]);
                    $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$tid]);
                }
            }
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $suffix . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testProductImageUploadValidationRejectsOversizedAndDisallowedFiles(): void
    {
        $this->invokeApi('GET', ['action' => 'get_user']);

        $_FILES = [
            'gambar' => ['name' => '', 'type' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0],
        ];
        $this->assertNull(\handleProductImageUpload('gambar'));

        $_FILES['gambar'] = ['name' => 'besar.jpg', 'type' => 'image/jpeg', 'tmp_name' => 'dummy', 'error' => UPLOAD_ERR_OK, 'size' => 3 * 1024 * 1024];
        $oversizeRejected = false;
        try {
            \handleProductImageUpload('gambar');
        } catch (\Exception $e) {
            $oversizeRejected = str_contains(strtolower($e->getMessage()), '2 mb');
        }
        $this->assertTrue($oversizeRejected);

        $_FILES['gambar'] = ['name' => 'shell.php', 'type' => 'application/x-httpd-php', 'tmp_name' => 'dummy', 'error' => UPLOAD_ERR_OK, 'size' => 1024];
        $extRejected = false;
        try {
            \handleProductImageUpload('gambar');
        } catch (\Exception $e) {
            $extRejected = str_contains(strtolower($e->getMessage()), 'format gambar tidak didukung');
        }
        $this->assertTrue($extRejected);

        $_FILES['gambar'] = ['name' => 'err.jpg', 'type' => 'image/jpeg', 'tmp_name' => 'dummy', 'error' => UPLOAD_ERR_INI_SIZE, 'size' => 1024];
        $iniErrRejected = false;
        try {
            \handleProductImageUpload('gambar');
        } catch (\Exception $e) {
            $iniErrRejected = str_contains(strtolower($e->getMessage()), 'terlalu besar');
        }
        $this->assertTrue($iniErrRejected);

        \deleteOldProductImage('uploads/products/../../api.php');
        $this->assertFileExists(self::PROJECT_ROOT . '/api.php');
    }

    // =========================================================================
    // B. LOGIN, LOGOUT, REGISTER, GET_USER, GET_STATE & RBAC
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testLoginRejectsEmptyCredentials(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'login'], [
            'username' => '',
            'password' => '',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('harus diisi', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testLoginRejectsWrongPassword(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'login'], [
            'username' => 'owner',
            'password' => 'password_pasti_salah_999',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('salah', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testLoginSucceedsWithValidCredentials(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_login_' . $suffix;
        $nama = 'UT Login User ' . $suffix;
        $uid = $this->seedTempUser($pdo, $uname, 'PassUt123!', 'kasir', $nama);

        try {
            $res = $this->invokeApi('POST', ['action' => 'login'], [
                'username' => $uname,
                'password' => 'PassUt123!',
            ]);
            $this->assertSame('success', $res['status']);
            $this->assertSame($uname, $res['user']['username']);
            $this->assertSame('kasir', $res['user']['role']);
            $this->assertArrayHasKey('state', $res);
        } finally {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$nama]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testLogoutSucceedsAndRecordsLog(): void
    {
        $pdo = $this->createPdoConnection();
        $nama = 'UT Logout ' . bin2hex(random_bytes(3));
        try {
            $res = $this->invokeApi('POST', ['action' => 'logout'], [], [
                'user_id' => 999,
                'username' => 'ut_logout',
                'nama' => $nama,
                'role' => 'kasir',
            ]);
            $this->assertSame('success', $res['status']);
        } finally {
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$nama]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetUserReturnsSessionDataWhenLoggedIn(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_user'], [], $this->ownerSession());
        $this->assertSame('success', $res['status']);
        $this->assertSame('owner', $res['user']['role']);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetStateAsOwnerReturnsUsersAndFullState(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_state'], [], $this->ownerSession());
        $this->assertSame('success', $res['status']);
        $this->assertArrayHasKey('products', $res['state']);
        $this->assertArrayHasKey('jurnal', $res['state']);
        $this->assertArrayHasKey('transactions', $res['state']);
        $this->assertNotEmpty($res['state']['users']);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetStateAsAdminReturnsStateAndUsers(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_state'], [], $this->adminSession());
        $this->assertSame('success', $res['status']);
        $this->assertNotEmpty($res['state']['users']);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetStateAsKasirHidesUsersList(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_state'], [], $this->kasirSession());
        $this->assertSame('success', $res['status']);
        $this->assertSame([], $res['state']['users']);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPublicRegisterBlocksOwnerRoleEscalation(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'register'], [
            'username' => 'hacker_test_' . time(),
            'password' => 'secret123',
            'nama' => 'Test Escalation',
            'role' => 'owner',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('hanya diizinkan untuk peran kasir', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPublicRegisterSucceedsForKasirAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_reg_' . $suffix;
        $nama = 'UT Register ' . $suffix;

        try {
            $res = $this->invokeApi('POST', ['action' => 'register'], [
                'username' => $uname,
                'password' => 'kasir123',
                'nama' => $nama,
                'role' => 'kasir',
            ]);
            $this->assertSame('success', $res['status']);
        } finally {
            $pdo->prepare('DELETE FROM users WHERE username = ?')->execute([$uname]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$nama]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRoleAuthorizationBlocksKasirFromOwnerAdminActions(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'add_product'], ['nama' => 'Unauthorized'], $this->kasirSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('akses ditolak', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testRoleAuthorizationBlocksAdminFromKasirCheckout(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'checkout'], ['cart' => []], $this->adminSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('hanya owner atau kasir', strtolower($res['message']));
    }

    // =========================================================================
    // C. CRUD USERS (TERPISAH PER METHOD + CLEANUP PENUH)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetUsersReturnsAllUsersForOwner(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_users'], [], $this->ownerSession());
        $this->assertSame('success', $res['status']);
        $this->assertNotEmpty($res['users']);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCreateUserValidationRejectsEmptyInput(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'create_user'], [
            'nama' => '',
            'username' => '',
            'password' => '',
            'role' => 'kasir',
        ], $this->ownerSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('wajib diisi', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCreateUserSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_cu_' . $suffix;

        try {
            $res = $this->invokeApi('POST', ['action' => 'create_user'], [
                'nama' => 'UT Karyawan ' . $suffix,
                'username' => $uname,
                'password' => 'pass1234',
                'role' => 'kasir',
            ], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil ditambahkan', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM users WHERE username = ?')->execute([$uname]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $uname . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateUserSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_uu_' . $suffix;
        $uid = $this->seedTempUser($pdo, $uname, 'oldpass', 'kasir', 'UT Before ' . $suffix);

        try {
            $res = $this->invokeApi('POST', ['action' => 'update_user'], [
                'id' => $uid,
                'nama' => 'UT After ' . $suffix,
                'username' => $uname,
                'password' => 'newpass123',
                'role' => 'admin',
            ], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil diperbarui', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $uname . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testDeleteUserRejectsSelfDeletion(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'delete_user'], [
            'id' => 3,
        ], $this->ownerSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('sedang digunakan', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testDeleteUserSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_du_' . $suffix;
        $uid = $this->seedTempUser($pdo, $uname, 'delpass', 'kasir', 'UT Del ' . $suffix);

        try {
            $res = $this->invokeApi('POST', ['action' => 'delete_user'], [
                'id' => $uid,
            ], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil dihapus', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $uname . '%']);
        }
    }

    // =========================================================================
    // D. CRUD PRODUK & HARGA GROSIR (TERPISAH PER METHOD + CLEANUP PENUH)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testAddProductValidationRejectsInvalidInput(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'add_product'], [
            'nama' => 'Produk Invalid',
            'merk' => 'TestBrand',
            'kategori' => 'Semen',
            'harga' => 0,
            'harga_modal' => -5000,
            'satuan' => 'Sak',
            'stok' => -1,
            'minStok' => 5,
        ], $this->ownerSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak valid', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testAddProductSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $nama = 'Material UT Add ' . $suffix;
        $barcode = 'UTADD' . $suffix;

        try {
            $res = $this->invokeApi('POST', ['action' => 'add_product'], [
                'nama' => $nama,
                'barcode' => $barcode,
                'merk' => 'MerkUT',
                'kategori' => 'Semen',
                'harga' => 70000,
                'harga_modal' => 50000,
                'satuan' => 'Sak',
                'stok' => 50,
                'minStok' => 10,
                'konversi' => '1 Sak = 40 Kg',
            ], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil ditambahkan', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM products WHERE barcode = ?')->execute([$barcode]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $nama . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateProductValidationRejectsNonExistentProduct(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'update_product'], [
            'id' => 999999,
            'nama' => 'Tidak Ada',
            'merk' => 'Tes',
            'kategori' => 'Besi',
            'harga' => 50000,
            'harga_modal' => 40000,
            'satuan' => 'Batang',
            'stok' => 10,
            'minStok' => 2,
        ], $this->adminSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak ditemukan', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateProductSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'up' . $suffix);
        $newName = 'Material UT Edited ' . $suffix;

        try {
            $res = $this->invokeApi('POST', ['action' => 'update_product'], [
                'id' => $prodId,
                'nama' => $newName,
                'barcode' => 'UTBCup' . $suffix,
                'merk' => 'MerkUT2',
                'kategori' => 'Besi',
                'harga' => 85000,
                'harga_modal' => 60000,
                'satuan' => 'Batang',
                'stok' => 75,
                'minStok' => 15,
                'konversi' => '1 Batang = 12 Meter',
            ], $this->adminSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil diperbarui', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $newName . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testSaveHargaGrosirSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'gr' . $suffix, 100.0, 70000, 50000.0);

        try {
            $res = $this->invokeApi('POST', ['action' => 'save_harga_grosir'], [
                'produk_id' => $prodId,
                'tiers' => [
                    ['min_qty' => 20, 'harga_satuan' => 65000],
                    ['min_qty' => 50, 'harga_satuan' => 62000],
                ],
            ], $this->ownerSession());
            $this->assertSame('success', $res['status']);

            $cnt = (int)$pdo->query("SELECT COUNT(*) FROM harga_grosir WHERE produk_id = {$prodId}")->fetchColumn();
            $this->assertSame(2, $cnt);
        } finally {
            $pdo->prepare('DELETE FROM harga_grosir WHERE produk_id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%Produk UT gr' . $suffix . '%']);
        }
    }

    // =========================================================================
    // E. SUPPLIER (CREATE & UPDATE VIA MOCK JSON INPUT + CLEANUP)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCreateSupplierValidationRejectsEmptyFields(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'create_supplier'], [], $this->ownerSession(), [
            'kode_supplier' => '',
            'nama_supplier' => '',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('wajib diisi', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCreateSupplierSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $kode = 'SUP-UT-' . bin2hex(random_bytes(3));

        try {
            $res = $this->invokeApi('POST', ['action' => 'create_supplier'], [], $this->ownerSession(), [
                'kode_supplier' => $kode,
                'nama_supplier' => 'PT Supplier Uji',
                'telepon' => '081234567890',
                'email' => 'ut@supplier.local',
                'alamat' => 'Jl. Uji No. 1',
            ]);
            $this->assertSame('success', $res['status']);
        } finally {
            $pdo->prepare('DELETE FROM suppliers WHERE kode_supplier = ?')->execute([$kode]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateSupplierValidationRejectsMissingFields(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'update_supplier'], [], $this->ownerSession(), [
            'id' => 0,
            'kode_supplier' => '',
            'nama_supplier' => '',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('wajib diisi', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateSupplierSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $kode = 'SUP-UPD-' . bin2hex(random_bytes(3));
        $pdo->prepare("INSERT INTO suppliers (kode_supplier, nama_supplier, telepon, email, alamat, status) VALUES (?, 'PT Sebelum', '0811', 'a@b.c', 'Alamat', 'Aktif')")
            ->execute([$kode]);
        $supId = (int)$pdo->lastInsertId();

        try {
            $res = $this->invokeApi('POST', ['action' => 'update_supplier'], [], $this->ownerSession(), [
                'id' => $supId,
                'kode_supplier' => $kode,
                'nama_supplier' => 'PT Sesudah Edit',
                'telepon' => '0899',
                'email' => 'edit@b.c',
                'alamat' => 'Alamat Baru',
                'status' => 'Aktif',
            ]);
            $this->assertSame('success', $res['status']);
        } finally {
            $pdo->prepare('DELETE FROM suppliers WHERE id = ?')->execute([$supId]);
        }
    }

    // =========================================================================
    // F. SHIFT KASIR, CHECKOUT, TITIP MATERIAL, VOID & CLOSE SHIFT
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOpenShiftRejectsNegativeInitialCash(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'open_shift'], [
            'kas_awal' => -1000,
        ], $this->kasirSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak boleh negatif', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOpenShiftSucceedsForTempKasirAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uname = 'ut_sh_' . $suffix;
        $nama = 'Kasir UT ' . $suffix;
        $uid = $this->seedTempUser($pdo, $uname, 'pass', 'kasir', $nama);

        try {
            $res = $this->invokeApi('POST', ['action' => 'open_shift'], [
                'kas_awal' => 250000,
            ], [
                'user_id' => $uid,
                'username' => $uname,
                'nama' => $nama,
                'role' => 'kasir',
            ]);
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil dibuka', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM kasir_shifts WHERE user_id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$nama]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckoutRejectsEmptyCart(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'checkout'], [
            'pelanggan' => 'Pelanggan Uji',
            'metode' => 'Tunai',
            'cart' => [],
            'bayar' => 0,
        ], $this->kasirSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('keranjang belanja kosong', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckoutRejectsInsufficientCashPayment(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $uid = $this->seedTempUser($pdo, 'ut_ck1_' . $suffix, 'pass', 'kasir', 'UT CK1 ' . $suffix);
        $prodId = $this->seedTempProduct($pdo, 'ck1' . $suffix, 20.0, 50000, 35000.0);
        $pdo->prepare("INSERT INTO kasir_shifts (user_id, kas_awal, kas_akhir_sistem, status) VALUES (?, 100000, 100000, 'buka')")
            ->execute([$uid]);
        $shiftId = (int)$pdo->lastInsertId();

        try {
            $res = $this->invokeApi('POST', ['action' => 'checkout'], [
                'pelanggan' => 'UT Kurang Bayar',
                'metode' => 'Tunai',
                'cart' => [['productId' => $prodId, 'qty' => 2, 'satuan' => 'Sak']],
                'bayar' => 100,
            ], [
                'user_id' => $uid,
                'username' => 'ut_ck1_' . $suffix,
                'nama' => 'UT CK1 ' . $suffix,
                'role' => 'kasir',
            ]);
            $this->assertSame('error', $res['status']);
            $this->assertStringContainsString('kurang', strtolower($res['message']));
        } finally {
            $pdo->prepare('DELETE FROM kasir_shifts WHERE id = ?')->execute([$shiftId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckoutTunaiSuccessWithDiscountAndWholesaleAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $kasirNama = 'UT CK2 ' . $suffix;
        $uid = $this->seedTempUser($pdo, 'ut_ck2_' . $suffix, 'pass', 'kasir', $kasirNama);
        $prodId = $this->seedTempProduct($pdo, 'ck2' . $suffix, 50.0, 60000, 40000.0);
        $pdo->prepare("INSERT INTO harga_grosir (produk_id, min_qty, harga_satuan) VALUES (?, 5, 55000)")
            ->execute([$prodId]);
        $pdo->prepare("INSERT INTO kasir_shifts (user_id, kas_awal, kas_akhir_sistem, status) VALUES (?, 100000, 100000, 'buka')")
            ->execute([$uid]);
        $shiftId = (int)$pdo->lastInsertId();
        $txId = 0;

        try {
            $res = $this->invokeApi('POST', ['action' => 'checkout'], [
                'pelanggan' => 'UT Grosir Diskon ' . $suffix,
                'metode' => 'Tunai',
                'diskon_nota' => 5000,
                'cart' => [
                    ['productId' => $prodId, 'qty' => 5, 'satuan' => 'Sak', 'diskon_item' => 2000],
                ],
                'bayar' => 500000,
            ], [
                'user_id' => $uid,
                'username' => 'ut_ck2_' . $suffix,
                'nama' => $kasirNama,
                'role' => 'kasir',
            ]);

            $this->assertSame('success', $res['status']);
            $this->assertTrue($res['nota']['items'][0]['is_grosir']);
            $this->assertSame(55000, $res['nota']['items'][0]['harga']);
            $txId = (int)$res['nota']['id'];
            $this->assertGreaterThan(0, $txId);

            // Pastikan stok berkurang tepat 5 Sak (50 -> 45)
            $stokAkhir = (float)$pdo->query("SELECT stok FROM products WHERE id = {$prodId}")->fetchColumn();
            $this->assertSame(45.0, $stokAkhir);
        } finally {
            if ($txId > 0) {
                $pdo->prepare('DELETE FROM jurnal WHERE transaction_id = ?')->execute([$txId]);
                $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
                $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            }
            $pdo->prepare('DELETE FROM kasir_shifts WHERE id = ?')->execute([$shiftId]);
            $pdo->prepare('DELETE FROM harga_grosir WHERE produk_id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ? OR aksi LIKE ?')->execute([$kasirNama, '%UT Grosir Diskon ' . $suffix . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckoutModeTitipMaterialSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $kasirNama = 'UT Titip ' . $suffix;
        $uid = $this->seedTempUser($pdo, 'ut_tp_' . $suffix, 'pass', 'kasir', $kasirNama);
        $prodId = $this->seedTempProduct($pdo, 'tp' . $suffix, 40.0, 50000, 35000.0);
        $pdo->prepare("INSERT INTO kasir_shifts (user_id, kas_awal, kas_akhir_sistem, status) VALUES (?, 100000, 100000, 'buka')")
            ->execute([$uid]);
        $shiftId = (int)$pdo->lastInsertId();
        $txId = 0;

        try {
            $res = $this->invokeApi('POST', ['action' => 'checkout'], [
                'pelanggan' => 'Kontraktor UT ' . $suffix,
                'alamat_pengiriman' => 'Proyek Bandung',
                'mode_pengiriman' => 'titip',
                'metode' => 'Transfer Bank',
                'cart' => [
                    ['productId' => $prodId, 'qty' => 10, 'qty_diambil' => 4, 'satuan' => 'Sak'],
                ],
                'bayar' => 600000,
            ], [
                'user_id' => $uid,
                'username' => 'ut_tp_' . $suffix,
                'nama' => $kasirNama,
                'role' => 'kasir',
            ]);

            $this->assertSame('success', $res['status']);
            $this->assertSame('sebagian', $res['nota']['status_pengiriman']);
            $txId = (int)$res['nota']['id'];
        } finally {
            if ($txId > 0) {
                $pdo->prepare('DELETE FROM jurnal WHERE transaction_id = ?')->execute([$txId]);
                $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
                $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            }
            $pdo->prepare('DELETE FROM kasir_shifts WHERE id = ?')->execute([$shiftId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$kasirNama]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testAmbilTitipanPartialDeliverySucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'at' . $suffix, 30.0, 50000, 35000.0);
        $notaNo = 'TX-UT-AT-' . $suffix;

        $pdo->prepare("
            INSERT INTO transactions (jenis_order, nota_no, pelanggan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman)
            VALUES ('offline_pos', ?, 'Pelanggan Titip UT', 'Tunai', 250000, 0, 27500, 277500, 277500, 0, 'selesai', 'sebagian')
        ")->execute([$notaNo]);
        $txId = (int)$pdo->lastInsertId();

        $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 5.00, 2.00, 50000, 0, 'Sak')")
            ->execute([$txId, $prodId]);
        $tiId = (int)$pdo->lastInsertId();
        $pengId = 0;

        try {
            $res = $this->invokeApi('POST', ['action' => 'ambil_titipan'], [
                'transaction_id' => $txId,
                'penerima' => 'Mandor UT',
                'supir_kendaraan' => 'D 1234 UT',
                'alamat_tujuan' => 'Jl. Proyek UT',
                'catatan' => 'Pengambilan tahap akhir',
                'items' => [
                    ['transaction_item_id' => $tiId, 'qty_kirim' => 3],
                ],
            ], $this->ownerSession());

            $this->assertSame('success', $res['status']);
            $this->assertStringStartsWith('SJ-', (string)$res['no_surat_jalan']);
            $pengId = (int)$res['pengiriman_id'];

            $stPeng = (string)$pdo->query("SELECT status_pengiriman FROM transactions WHERE id = {$txId}")->fetchColumn();
            $this->assertSame('selesai', $stPeng);
        } finally {
            if ($pengId > 0) {
                $pdo->prepare('DELETE FROM pengiriman_titipan_items WHERE pengiriman_id = ?')->execute([$pengId]);
                $pdo->prepare('DELETE FROM pengiriman_titipan WHERE id = ?')->execute([$pengId]);
            }
            $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $notaNo . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testVoidTransactionSucceedsWithReversalJournalAndStockRestore(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'vd' . $suffix, 18.0, 50000, 35000.0);
        $notaNo = 'TX-UT-VD-' . $suffix;

        $pdo->prepare("
            INSERT INTO transactions (jenis_order, nota_no, pelanggan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman)
            VALUES ('offline_pos', ?, 'Pelanggan Void UT', 'Tunai', 100000, 0, 11000, 111000, 111000, 0, 'selesai', 'selesai')
        ")->execute([$notaNo]);
        $txId = (int)$pdo->lastInsertId();

        $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 2.00, 2.00, 50000, 0, 'Sak')")
            ->execute([$txId, $prodId]);

        $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES ('JRN-UT1', ?, CURDATE(), '111', 'Kas Toko', 111000, 0, 'Test')")
            ->execute([$txId]);
        $pdo->prepare("INSERT INTO jurnal (jurnal_no, transaction_id, tanggal, ref, akun, d, k, `desc`) VALUES ('JRN-UT1', ?, CURDATE(), '411', 'Pendapatan Penjualan', 0, 111000, 'Test')")
            ->execute([$txId]);

        try {
            $res = $this->invokeApi('POST', ['action' => 'void_transaction'], [
                'transaction_id' => $txId,
                'status_baru' => 'void',
                'alasan' => 'UT Void Test ' . $suffix,
            ], $this->ownerSession());

            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('jurnal balik', strtolower($res['message']));

            // Stok harus kembali dari 18 -> 20
            $stokRestored = (float)$pdo->query("SELECT stok FROM products WHERE id = {$prodId}")->fetchColumn();
            $this->assertSame(20.0, $stokRestored);

            // Jurnal balik harus tercatat (2 asli + 2 reversal = 4)
            $jrnCount = (int)$pdo->query("SELECT COUNT(*) FROM jurnal WHERE transaction_id = {$txId}")->fetchColumn();
            $this->assertSame(4, $jrnCount);
        } finally {
            $pdo->prepare('DELETE FROM jurnal WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $notaNo . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCloseShiftSucceedsWithCashReconciliationAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $kasirNama = 'Kasir Close ' . $suffix;
        $uid = $this->seedTempUser($pdo, 'ut_cs_' . $suffix, 'pass', 'kasir', $kasirNama);
        $pdo->prepare("INSERT INTO kasir_shifts (user_id, kas_awal, kas_akhir_sistem, status) VALUES (?, 300000, 300000, 'buka')")
            ->execute([$uid]);
        $shiftId = (int)$pdo->lastInsertId();

        try {
            $res = $this->invokeApi('POST', ['action' => 'close_shift'], [
                'shift_id' => $shiftId,
                'kas_akhir_fisik' => 300000,
            ], [
                'user_id' => $uid,
                'username' => 'ut_cs_' . $suffix,
                'nama' => $kasirNama,
                'role' => 'kasir',
            ]);

            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('klop', strtolower($res['message']));

            $stShift = (string)$pdo->query("SELECT status FROM kasir_shifts WHERE id = {$shiftId}")->fetchColumn();
            $this->assertSame('tutup', $stShift);
        } finally {
            $pdo->prepare('DELETE FROM kasir_shifts WHERE id = ?')->execute([$shiftId]);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $pdo->prepare('DELETE FROM activity_logs WHERE user = ?')->execute([$kasirNama]);
        }
    }

    // =========================================================================
    // G. ONLINE ORDER (CREATE, TRACK, GET, UPDATE STATUS SELESAI & BATAL)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOnlineOrderRejectsMissingAddress(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'create_online_order'], [
            'nama_pembeli' => 'Budi Uji',
            'no_hp' => '081234567890',
            'metode_pengambilan' => 'kirim_alamat',
            'alamat' => '',
            'metode_pembayaran' => 'Bayar di Toko / COD',
            'cart' => [['productId' => 1, 'qty' => 1]],
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('alamat', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testOnlineOrderRejectsQuantityExceedingStock(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'create_online_order'], [
            'nama_pembeli' => 'Budi Uji',
            'no_hp' => '081234567890',
            'metode_pengambilan' => 'ambil_toko',
            'metode_pembayaran' => 'Bayar di Toko / COD',
            'cart' => [['productId' => 1, 'qty' => 999999]],
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak mencukupi', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCreateOnlineOrderCodSucceedsAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'oo' . $suffix, 25.0, 60000, 42000.0);
        $txId = 0;
        $orderNo = '';

        try {
            $res = $this->invokeApi('POST', ['action' => 'create_online_order'], [
                'nama_pembeli' => 'Pembeli Online UT ' . $suffix,
                'no_hp' => '081299998888',
                'metode_pengambilan' => 'kirim_alamat',
                'alamat' => 'Jl. Sariwangi UT No. 99',
                'metode_pembayaran' => 'Bayar di Toko / COD',
                'catatan_pembeli' => 'Kirim pagi',
                'cart' => [['productId' => $prodId, 'qty' => 2.5]],
            ]);

            $this->assertSame('success', $res['status']);
            $this->assertStringStartsWith('ORD-', (string)$res['order']['nota_no']);
            $this->assertSame('menunggu_konfirmasi', $res['order']['status_pesanan']);
            $txId = (int)$res['order']['id'];
            $orderNo = (string)$res['order']['nota_no'];

            $stokSisa = (float)$pdo->query("SELECT stok FROM products WHERE id = {$prodId}")->fetchColumn();
            $this->assertSame(22.5, $stokSisa);
        } finally {
            if ($txId > 0) {
                $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
                $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            }
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            if ($orderNo !== '') {
                $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $orderNo . '%']);
            }
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testTrackOnlineOrderFindsOrderByCodeAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'tr' . $suffix, 10.0, 50000, 35000.0);
        $orderNo = 'ORD-UT-TR-' . $suffix;

        $pdo->prepare("
            INSERT INTO transactions (jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, metode_pengambilan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, status_pesanan, payment_status)
            VALUES ('online_customer', ?, 'Tracker UT', 'Tracker UT', '081377776666', 'ambil_toko', 'Bayar di Toko / COD', 50000, 0, 5500, 55500, 0, 0, 'selesai', 'titip', 'diproses', 'unpaid')
        ")->execute([$orderNo]);
        $txId = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 1, 0, 50000, 0, 'Sak')")
            ->execute([$txId, $prodId]);

        try {
            $res = $this->invokeApi('GET', ['action' => 'track_online_order', 'query' => $orderNo]);
            $this->assertSame('success', $res['status']);
            $this->assertCount(1, $res['orders']);
            $this->assertSame($orderNo, $res['orders'][0]['nota_no']);
            $this->assertSame('diproses', $res['orders'][0]['status_pesanan']);
        } finally {
            $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testGetOnlineOrdersReturnsListForStaff(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'get_online_orders'], [], $this->kasirSession());
        $this->assertSame('success', $res['status']);
        $this->assertArrayHasKey('orders', $res);
        $this->assertArrayHasKey('pending_count', $res);
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateOrderStatusToSelesaiRecordsJournalAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'os' . $suffix, 20.0, 50000, 32000.0);
        $orderNo = 'ORD-UT-OK-' . $suffix;

        $pdo->prepare("
            INSERT INTO transactions (jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, metode_pengambilan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, status_pesanan, payment_status)
            VALUES ('online_customer', ?, 'UT Order Selesai', 'UT Order Selesai', '081211112222', 'ambil_toko', 'Bayar di Toko / COD', 100000, 0, 11000, 111000, 0, 0, 'selesai', 'titip', 'diproses', 'unpaid')
        ")->execute([$orderNo]);
        $txId = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 2, 0, 50000, 0, 'Sak')")
            ->execute([$txId, $prodId]);

        try {
            $res = $this->invokeApi('POST', ['action' => 'update_order_status'], [
                'transaction_id' => $txId,
                'status_pesanan' => 'selesai',
            ], $this->kasirSession());

            $this->assertSame('success', $res['status']);
            $jrnCount = (int)$pdo->query("SELECT COUNT(*) FROM jurnal WHERE transaction_id = {$txId}")->fetchColumn();
            $this->assertSame(4, $jrnCount, 'Order online selesai harus mencatat jurnal Penjualan & HPP (4 baris).');
        } finally {
            $pdo->prepare('DELETE FROM jurnal WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $orderNo . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUpdateOrderStatusToDibatalkanRestoresStockAndCleansUp(): void
    {
        $pdo = $this->createPdoConnection();
        $suffix = bin2hex(random_bytes(3));
        $prodId = $this->seedTempProduct($pdo, 'oc' . $suffix, 15.0, 50000, 32000.0);
        $orderNo = 'ORD-UT-CL-' . $suffix;

        $pdo->prepare("
            INSERT INTO transactions (jenis_order, nota_no, pelanggan, nama_pembeli, no_hp_pembeli, metode_pengambilan, metode_pembayaran, subtotal, diskon_nota, tax, total, bayar, kembalian, status_transaksi, status_pengiriman, status_pesanan, payment_status)
            VALUES ('online_customer', ?, 'UT Order Batal', 'UT Order Batal', '081233334444', 'ambil_toko', 'Bayar di Toko / COD', 100000, 0, 11000, 111000, 0, 0, 'selesai', 'titip', 'menunggu_konfirmasi', 'unpaid')
        ")->execute([$orderNo]);
        $txId = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, qty_diambil, harga, diskon_item, satuan) VALUES (?, ?, 4, 0, 50000, 0, 'Sak')")
            ->execute([$txId, $prodId]);

        try {
            $res = $this->invokeApi('POST', ['action' => 'update_order_status'], [
                'transaction_id' => $txId,
                'status_pesanan' => 'dibatalkan',
            ], $this->kasirSession());

            $this->assertSame('success', $res['status']);
            $stokAkhir = (float)$pdo->query("SELECT stok FROM products WHERE id = {$prodId}")->fetchColumn();
            $this->assertSame(19.0, $stokAkhir, 'Pembatalan order online harus mengembalikan 4 Sak ke stok.');
        } finally {
            $pdo->prepare('DELETE FROM transaction_items WHERE transaction_id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM transactions WHERE id = ?')->execute([$txId]);
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$prodId]);
            $pdo->prepare('DELETE FROM activity_logs WHERE aksi LIKE ?')->execute(['%' . $orderNo . '%']);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testMidtransNotificationRejectsInvalidSignature(): void
    {
        $res = $this->invokeApi('POST', ['action' => 'midtrans_notification'], [], null, [
            'order_id' => 'ORD-FAKE-001',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => 'tampered-signature',
            'transaction_status' => 'settlement',
        ]);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('signature', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testCheckMidtransStatusRejectsNotFoundOrder(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'check_midtrans_status', 'order_id' => 'ORD-TIDAK-ADA-999']);
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak ditemukan', strtolower($res['message']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testUnknownApiActionReturnsError(): void
    {
        $res = $this->invokeApi('GET', ['action' => 'aksi_tidak_dikenali_ut'], [], $this->ownerSession());
        $this->assertSame('error', $res['status']);
        $this->assertStringContainsString('tidak dikenali', strtolower($res['message']));
    }

    // =========================================================================
    // H. CLEAR LOGS (NON-DESTRUKTIF: SNAPSHOT & RESTORE PENUH)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testClearLogsSucceedsAndRestoresOriginalLogs(): void
    {
        $pdo = $this->createPdoConnection();
        // Snapshot seluruh baris activity_logs sebelum dibersihkan
        $backupLogs = $pdo->query('SELECT id, waktu, user, aksi, tipe FROM activity_logs ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);

        try {
            $res = $this->invokeApi('POST', ['action' => 'clear_logs'], [], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertStringContainsString('berhasil dibersihkan', strtolower($res['message']));
        } finally {
            // Pulihkan seluruh log produksi asli persis seperti semula
            $pdo->exec('DELETE FROM activity_logs');
            if (!empty($backupLogs)) {
                $stmtRestore = $pdo->prepare('INSERT INTO activity_logs (id, waktu, user, aksi, tipe) VALUES (?, ?, ?, ?, ?)');
                foreach ($backupLogs as $log) {
                    $stmtRestore->execute([$log['id'], $log['waktu'], $log['user'], $log['aksi'], $log['tipe']]);
                }
            }
        }
    }

    // =========================================================================
    // I. AI ASSISTANT / CHATBOT OPERASIONAL (SELURUH INTENT + RBAC + CLEANUP)
    // =========================================================================

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotEstimasiMaterialCoversAllMaterialTypes(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'hitung estimasi cat 50 m2, semen plester 40 m2, keramik 24 m2, dan besi 60 m';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('estimasi_material', $res['intent']);
            $this->assertStringContainsString('Cat Tembok', $res['reply']);
            $this->assertStringContainsString('Semen', $res['reply']);
            $this->assertStringContainsString('Keramik', $res['reply']);
            $this->assertStringContainsString('Besi Beton', $res['reply']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotCekTitipanMaterial(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'cek daftar titip material ut';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('cek_titipan', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotRingkasanOmzetDanShiftAsOwner(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'ringkasan omzet penjualan hari ini dan shift kasir ut';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('ringkasan_penjualan_shift', $res['intent']);
            $this->assertStringContainsString('Ringkasan Operasional Hari Ini', $res['reply']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotRbacDeniesSalesReportForKasir(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'berapa omzet penjualan hari ini ut';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->kasirSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('rbac_denied', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotStatusShiftAsKasir(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'cek status shift kasir saya ut';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->kasirSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('status_shift_kasir', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotStokMenipis(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'material apa yang stoknya menipis ut';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('stok_menipis', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotCekProdukSpesifik(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'cek stok semen gresik';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('cek_produk', $res['intent']);
            $this->assertStringContainsString('Semen Gresik', $res['reply']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotDaftarStokUmum(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'lihat semua katalog produk';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('daftar_stok', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testChatbotHelpFallback(): void
    {
        $pdo = $this->createPdoConnection();
        $msg = 'assalamualaikum selamat pagi';
        try {
            $res = $this->invokeApi('POST', ['action' => 'chatbot'], ['message' => $msg], $this->ownerSession());
            $this->assertSame('success', $res['status']);
            $this->assertSame('help', $res['intent']);
        } finally {
            $pdo->prepare('DELETE FROM chatbot_logs WHERE pertanyaan = ?')->execute([$msg]);
        }
    }

    // =========================================================================
    // J. STOK DESIMAL + GROSIR (PDO ROLLBACK) & CHAT API
    // =========================================================================

    public function testDecimalStockManagementAndWholesaleTierSelection(): void
    {
        $pdo = $this->createPdoConnection();

        $pdo->beginTransaction();
        try {
            $row = $pdo->query("
                SELECT p.id, p.nama, p.harga, p.stok, g.min_qty, g.harga_satuan
                FROM products p
                INNER JOIN harga_grosir g ON g.produk_id = p.id
                WHERE p.stok >= 1
                ORDER BY p.id ASC, g.min_qty ASC
                LIMIT 1
            ")->fetch();

            $this->assertIsArray($row);

            $prodId = (int)$row['id'];
            $initialStock = (float)$row['stok'];
            $normalPrice = (float)$row['harga'];
            $minQty = (float)$row['min_qty'];

            $expectedStock = round($initialStock - 0.50, 2);
            $pdo->prepare('UPDATE products SET stok = ROUND(stok - ?, 2) WHERE id = ?')->execute([0.50, $prodId]);

            $stmtCheck = $pdo->prepare('SELECT stok FROM products WHERE id = ?');
            $stmtCheck->execute([$prodId]);
            $this->assertSame($expectedStock, round((float)$stmtCheck->fetchColumn(), 2));

            $stmtTier = $pdo->prepare('SELECT harga_satuan FROM harga_grosir WHERE produk_id = ? AND min_qty <= ? ORDER BY min_qty DESC LIMIT 1');
            $stmtTier->execute([$prodId, $minQty]);
            $wholesalePrice = (float)$stmtTier->fetchColumn();

            $this->assertGreaterThan(0, $wholesalePrice);
            $this->assertLessThan($normalPrice, $wholesalePrice);
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    public function testChatApiListRoomsGetMessagesAndValidation(): void
    {
        $roomsRes = $this->invokeChatApi('GET', ['action' => 'list_rooms']);
        $this->assertTrue($roomsRes['ok'] ?? false);
        $this->assertNotEmpty($roomsRes['rooms']);

        $firstRoomId = (int)$roomsRes['rooms'][0]['id'];

        $msgRes = $this->invokeChatApi('GET', ['action' => 'get_messages', 'room_id' => $firstRoomId]);
        $this->assertTrue($msgRes['ok'] ?? false);
        $this->assertIsArray($msgRes['messages']);

        $emptyRes = $this->invokeChatApi('POST', ['action' => 'send_message'], [
            'room_id' => $firstRoomId,
            'sender_name' => 'UnitTester',
            'sender_role' => 'customer',
            'message' => '   ',
        ]);
        $this->assertFalse($emptyRes['ok'] ?? true);
        $this->assertStringContainsString('tidak boleh kosong', strtolower((string)($emptyRes['error'] ?? '')));

        $unknownRes = $this->invokeChatApi('GET', ['action' => 'unknown_xyz']);
        $this->assertFalse($unknownRes['ok'] ?? true);
        $this->assertStringContainsString('tidak dikenali', strtolower((string)($unknownRes['error'] ?? '')));
    }
}
