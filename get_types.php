<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Check if brand parameter is provided
if (!isset($_GET['brand']) || empty($_GET['brand'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Brand parameter is required']);
    exit;
}

$brand = $_GET['brand'];
$baseURL = 'https://encar-api.site/api/v1';
$apiKey = 'ollmzkhaY0tRQq30s3ldPmXIYQnmOe6h'; // Replace with your actual API key

// Initialize cURL
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $baseURL . '/manufacturers/' . $brand . '/types',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => [
        'X-API-KEY: ' . $apiKey,
        'Accept: application/json'
    ],
]);

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);

curl_close($curl);

// Handle cURL errors
if ($error) {
    http_response_code(500);
    echo json_encode(['error' => 'Request failed: ' . $error]);
    exit;
}

// Handle HTTP errors
if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo json_encode(['error' => 'API request failed with status: ' . $httpCode]);
    exit;
}

// Return the response
echo $response;
