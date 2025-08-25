<?php
// File untuk menguji API secara langsung tanpa JavaScript

// Tampilkan semua error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// URL API yang akan diuji (gunakan URL relatif)
$apiUrl = '../api/barang';

echo "<h1>Pengujian API Langsung</h1>";
echo "<h2>URL: $apiUrl</h2>";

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
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

echo "<h2>HTTP Status Code: $httpCode</h2>";
echo "<h2>Content Type: $contentType</h2>";

// Cek error
if (curl_errno($ch)) {
    echo "<h2>cURL Error:</h2>";
    echo "<pre>" . curl_error($ch) . "</pre>";
} else {
    // Tampilkan response body mentah
    echo "<h2>Response Body (Raw):</h2>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    // Coba parse sebagai JSON
    $jsonData = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "<h2>Response Body (Parsed JSON):</h2>";
        echo "<pre>" . htmlspecialchars(json_encode($jsonData, JSON_PRETTY_PRINT)) . "</pre>";
    } else {
        echo "<h2>JSON Parse Error:</h2>";
        echo "<pre>" . json_last_error_msg() . "</pre>";
    }
}

// Tutup cURL
curl_close($ch);
?>
