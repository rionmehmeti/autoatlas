<?php
// proxy.php

// Your API key
$apiKey = 'GOX1d71pmEdydRctioXunqWsKSODNftB';

// Base API URL
$baseURL = 'https://encar-api.site/api/v1/cars';

// Ensure manufacturer is provided
if (empty($_GET['manufacturer'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Manufacturer parameter is required.']);
    exit;
}

// Build query parameters from GET request
$allowedParams = [
    'manufacturer', 'model', 'year_from', 'year_to', 'price_from', 'price_to',
    'fuel', 'transmission', 'color', 'vin', 'has_accidents', 'max_owners',
    'sort_by', 'sort_direction', 'per_page'
];

$queryParams = [];
foreach ($allowedParams as $param) {
    if (isset($_GET[$param])) {
        $queryParams[$param] = $_GET[$param];
    }
}

// Build the query string
$queryString = http_build_query($queryParams);

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseURL . '?' . $queryString);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'x-api-key: ' . $apiKey,
    'Accept: application/json'
]);

// Execute request
$response = curl_exec($ch);

// Handle errors
if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => curl_error($ch)]);
    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Set the same response code as the API
http_response_code($httpCode);

// Return the API response
header('Content-Type: application/json');
echo $response;
