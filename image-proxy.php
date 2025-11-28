<?php
// Create a new file: image-proxy.php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

if (!isset($_GET['url'])) {
    http_response_code(400);
    die('URL parameter is required');
}

$imageUrl = $_GET['url'];

// Validate URL
if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    die('Invalid URL');
}

// Check if URL is from allowed domains (security measure)
$allowedDomains = ['ci.encar.com', 'encar.com'];
$urlHost = parse_url($imageUrl, PHP_URL_HOST);

$isAllowed = false;
foreach ($allowedDomains as $domain) {
    if (strpos($urlHost, $domain) !== false) {
        $isAllowed = true;
        break;
    }
}

if (!$isAllowed) {
    http_response_code(403);
    die('Domain not allowed');
}

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $imageUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');

// Execute request
$imageData = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

if (curl_errno($ch)) {
    curl_close($ch);
    http_response_code(500);
    die('Failed to fetch image: ' . curl_error($ch));
}

curl_close($ch);

if ($httpCode !== 200) {
    http_response_code($httpCode);
    die('Failed to fetch image');
}

// Set appropriate content type
if ($contentType) {
    header('Content-Type: ' . $contentType);
} else {
    header('Content-Type: image/jpeg'); // Default fallback
}

// Cache headers (optional)
header('Cache-Control: public, max-age=3600');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');

// Output the image
echo $imageData;
?>