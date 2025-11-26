<?php

/**
 * Xendit Helper (Siap pakai untuk XAMPP / Development)
 * Mendukung Virtual Account, QRIS, dan Invoice
 */

/**
 * Ambil API Key Xendit
 * Pastikan sebelum memanggil helper ini, sudah set:
 * putenv('XENDIT_API_KEY=API_KEY_ANDA');
 */

/**
 * Cek apakah cURL tersedia
 */
function check_curl()
{
    if (!function_exists('curl_version')) {
        echo "<h2>⚠ cURL tidak aktif di PHP</h2>";
        echo "<p>Script ini membutuhkan ekstensi cURL agar bisa berfungsi.</p>";
        echo "<p>Langkah-langkah untuk mengaktifkan cURL di XAMPP/PHP 8+:</p>";
        echo "<ol>
                <li>Buka <b>php.ini</b> yang digunakan Apache (lihat <code>phpinfo()</code> di browser, cari 'Loaded Configuration File').</li>
                <li>Pastikan baris <code>extension=curl</code> tidak dikomentari (hapus tanda <b>;</b> jika ada).</li>
                <li>Pastikan file <code>php_curl.dll</code> dan DLL dependency seperti <code>libcrypto-1_1-x64.dll</code> dan <code>libssl-1_1-x64.dll</code> ada di folder PHP.</li>
                <li>Tambahkan folder PHP ke <b>Environment Variables → PATH</b> (misal: <code>C:\xampp\php\</code>).</li>
                <li>Restart Apache di XAMPP Control Panel.</li>
              </ol>";
        echo "<p>Setelah melakukan langkah-langkah di atas, reload halaman ini.</p>";
        exit;
    }
}
function get_xendit_api_key()
{
    $key = getenv('XENDIT_API_KEY');
    if (!$key) {
        throw new Exception("Xendit API Key belum diset di environment. Gunakan putenv('XENDIT_API_KEY=...')");
    }
    return $key;
}

/**
 * Fungsi request ke Xendit API
 * @param string $method GET / POST / PUT / DELETE
 * @param string $path endpoint Xendit (misal: /callback_virtual_accounts)
 * @param array|null $data payload JSON
 * @return array ['status' => HTTP code, 'body' => response array]
 */
function xendit_request($method, $path, $data = null)
{
    // $api_key = get_xendit_api_key();
    $api_key = getenv('XENDIT_API_KEY');
    $baseUrl = 'https://api.xendit.co';
    $url = $baseUrl . $path;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $api_key . ':');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    // if ($data !== null) {
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        throw new Exception("Curl error: $error_msg");
    }

    curl_close($ch);

    $decoded = json_decode($response, true);
    if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Response JSON tidak valid: $response");
    }

    return ['status' => $httpcode, 'body' => $decoded];
}

/**
 * Buat Virtual Account
 */
function create_virtual_account($external_id, $bank_code, $name, $expected_amount)
{
    $payload = [
        'external_id' => $external_id,
        'bank_code' => $bank_code,
        'name' => $name,
        'expected_amount' => $expected_amount,
        'is_closed' => true   // wajib jika pakai expected_amount
    ];
    return xendit_request('POST', '/callback_virtual_accounts', $payload);
}

/**
 * Buat QRIS
 */
function create_qris($external_id, $amount, $callback_url)
{
    $payload = [
        "external_id" => $external_id,
        "type" => "DYNAMIC",
        "amount" => intval($amount),
        "callback_url" => $callback_url,
        "currency" => "IDR"
    ];

    return xendit_request('POST', '/qr_codes', $payload);
}

/**
 * Buat Invoice / Payment Link
 */
function create_invoice($external_id, $amount, $description, $success_url, $failure_url)
{
    $payload = [
        'external_id' => $external_id,
        'amount' => $amount,
        'description' => $description,
        'success_redirect_url' => $success_url,
        'failure_redirect_url' => $failure_url
    ];
    return xendit_request('POST', '/v2/invoices', $payload);
}
