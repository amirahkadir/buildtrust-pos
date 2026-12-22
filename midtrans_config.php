<?php
/**
 * midtrans_config.php
 * Konfigurasi Integrasi Pembayaran QRIS Midtrans (Sandbox)
 * BuildTrust POS - Tahap 7 (PHP Native cURL, tanpa ketergantungan Composer)
 */

define('MIDTRANS_IS_PRODUCTION', false);
define('MIDTRANS_CLIENT_KEY', 'Mid-client-9Pj8I4oPVkhrw-k4');
define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-Kqnov2i_ROgVrq.A0Bw9MEZC');

define(
    'MIDTRANS_SNAP_JS_URL',
    MIDTRANS_IS_PRODUCTION
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js'
);

define(
    'MIDTRANS_SNAP_API_URL',
    MIDTRANS_IS_PRODUCTION
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions'
);

define(
    'MIDTRANS_CORE_API_URL',
    MIDTRANS_IS_PRODUCTION
        ? 'https://api.midtrans.com/v2'
        : 'https://api.sandbox.midtrans.com/v2'
);

/**
 * Helper cURL internal ke API Midtrans dengan HTTP Basic Auth (Server Key).
 */
function midtransHttpRequest(string $method, string $url, ?array $payload = null): array {
    if (!function_exists('curl_init')) {
        throw new Exception('Ekstensi PHP cURL tidak aktif. Aktifkan extension=curl pada php.ini.');
    }

    $ch = curl_init();
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode(MIDTRANS_SERVER_KEY . ':')
    ];

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => false, // Menghindari kendala CA bundle lokal XAMPP/Laragon di Sandbox
        CURLOPT_SSL_VERIFYHOST => 0
    ]);

    if (strtoupper($method) === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload ?? []));
    }

    $rawBody = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($rawBody === false) {
        throw new Exception('Gagal terhubung ke server Midtrans Sandbox: ' . $curlErr);
    }

    $decoded = json_decode($rawBody, true);
    if (!is_array($decoded)) {
        $decoded = ['raw' => $rawBody];
    }

    return [
        'http_code' => $httpCode,
        'body' => $decoded
    ];
}

/**
 * Membuat Snap Transaction di Midtrans Sandbox (diprioritaskan ke channel QRIS).
 * Jika channel spesifik QRIS belum diaktifkan di akun Sandbox, otomatis fallback ke seluruh channel aktif.
 */
function midtransCreateSnapTransaction(array $params): array {
    // Pastikan gross_amount adalah integer bulat Rupiah >= 1
    if (isset($params['transaction_details']['gross_amount'])) {
        $params['transaction_details']['gross_amount'] = max(1, (int)round($params['transaction_details']['gross_amount']));
    }

    // Prioritaskan QRIS (other_qris & gopay yang menampilkan QRIS di Midtrans Sandbox)
    $qrisParams = $params;
    if (!isset($qrisParams['enabled_payments'])) {
        $qrisParams['enabled_payments'] = ['other_qris', 'gopay'];
    }

    $res = midtransHttpRequest('POST', MIDTRANS_SNAP_API_URL, $qrisParams);

    // Fallback jika akun Sandbox belum mengaktifkan salah satu channel spesifik
    if ($res['http_code'] >= 400) {
        $errMessages = implode(' ', (array)($res['body']['error_messages'] ?? []));
        if (stripos($errMessages, 'payment') !== false || stripos($errMessages, 'channel') !== false) {
            unset($qrisParams['enabled_payments']);
            $res = midtransHttpRequest('POST', MIDTRANS_SNAP_API_URL, $qrisParams);
        }
    }

    if ($res['http_code'] < 200 || $res['http_code'] >= 300 || empty($res['body']['token'])) {
        $errMsg = implode('; ', (array)($res['body']['error_messages'] ?? []));
        if (empty($errMsg)) {
            $errMsg = $res['body']['status_message'] ?? ('HTTP ' . $res['http_code']);
        }
        throw new Exception('Midtrans Snap gagal membuat transaksi: ' . $errMsg);
    }

    return [
        'snap_token' => $res['body']['token'],
        'redirect_url' => $res['body']['redirect_url'] ?? ''
    ];
}

/**
 * Mengecek status transaksi secara real-time ke Midtrans Core API Sandbox.
 */
function midtransCheckTransactionStatus(string $orderId): array {
    $url = MIDTRANS_CORE_API_URL . '/' . rawurlencode($orderId) . '/status';
    $res = midtransHttpRequest('GET', $url);

    if ($res['http_code'] === 404) {
        return [
            'found' => false,
            'transaction_status' => 'pending',
            'status_message' => 'Pembayaran belum dipilih/diselesaikan di popup Midtrans.'
        ];
    }

    if ($res['http_code'] < 200 || $res['http_code'] >= 300) {
        $msg = $res['body']['status_message'] ?? ('HTTP ' . $res['http_code']);
        throw new Exception('Gagal memeriksa status Midtrans: ' . $msg);
    }

    $body = $res['body'];
    return [
        'found' => true,
        'order_id' => $body['order_id'] ?? $orderId,
        'transaction_id' => $body['transaction_id'] ?? null,
        'transaction_status' => $body['transaction_status'] ?? 'pending',
        'fraud_status' => $body['fraud_status'] ?? 'accept',
        'payment_type' => $body['payment_type'] ?? 'qris',
        'gross_amount' => $body['gross_amount'] ?? '0',
        'status_message' => $body['status_message'] ?? ''
    ];
}

/**
 * Verifikasi Signature Key (SHA-512) untuk Webhook Notification dari Midtrans.
 */
function midtransVerifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool {
    $expected = hash('sha512', $orderId . $statusCode . $grossAmount . MIDTRANS_SERVER_KEY);
    return hash_equals($expected, $signatureKey);
}
