# LipaHub PHP SDK

The official PHP library for integrating LipaHub (Tanzania Mobile Money - M-Pesa, Tigo Pesa, Airtel Money, Halotel) into your PHP application.

## Installation

You can install this SDK directly from GitHub:

```bash
git clone https://github.com/BONIFACE6325/php-library.git
cd php-library
composer install
```

## Usage

### 1. Initialize the SDK

For testing, you can use the `sandbox` environment which doesn't require any real credentials.

```php
<?php
require_php 'vendor/autoload.php';

use LipaHub\TzPay;

// Initialize SDK (Sandbox mode by default)
$tzpay = new TzPay(['environment' => 'sandbox']);
```

### 2. Request a Payment (USSD Push)

```php
// Initiate USSD Push
$response = $tzpay->requestPayment([
    'phone' => '255714542241',
    'amount' => 1000,
    'reference' => 'ORDER-' . time()
]);

if ($response['success']) {
    echo "Payment initiated successfully! Transaction ID: " . $response['transactionId'];
} else {
    echo "Error: " . $response['message'];
}
?>
```

### 3. Query Payment Status

```php
$status = $tzpay->queryStatus('ORDER-123456');
echo "Status: " . $status['status'];
```

## Production Mode
To use the live ClickPesa gateway, initialize the SDK with your live API keys:
```php
$tzpay = new TzPay([
    'environment' => 'production',
    'gateway' => [
        'clickpesa' => [
            'apiKey' => 'YOUR_API_KEY',
            'apiSecret' => 'YOUR_API_SECRET'
        ]
    ]
]);
```
