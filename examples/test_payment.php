<?xml version="1.0" encoding="UTF-8"?>
<?php
require_once __DIR__ . '/../src/LipaHub.php';

use LipaHub\LipaHub;

$api_key = 'YOUR_API_KEY';
$api_secret = 'YOUR_API_SECRET';

$umoja = new LipaHub([
    'apiKey' => $api_key,
    'apiSecret' => $api_secret,
    'environment' => 'sandbox'
]);

echo "--- Starting LipaHub Payment Test (PHP) ---\n";

try {
    $response = $umoja->requestPayment([
        'phone' => '255754123456',
        'amount' => 5000,
        'reference' => 'PHP-TEST-001'
    ]);

    print_r($response);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
