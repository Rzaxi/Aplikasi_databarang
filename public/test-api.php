<?php
// File untuk menguji API secara langsung

// Set header untuk menampilkan output sebagai JSON
header('Content-Type: application/json');

// URL API yang akan diuji
$apiUrl = 'http://localhost/aplikasi_data_barang/public/api/barang';

// Inisialisasi cURL
$ch = curl_init();

// Set opsi cURL
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json'
]);

// Eksekusi request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Cek error
if (curl_errno($ch)) {
    echo json_encode([
        'error' => 'cURL Error: ' . curl_error($ch),
        'code' => curl_errno($ch)
    ]);
} else {
    // Tampilkan response code dan response body
    echo json_encode([
        'http_code' => $httpCode,
        'response' => json_decode($response, true) ?: $response
    ]);
}

// Tutup cURL
curl_close($ch);
