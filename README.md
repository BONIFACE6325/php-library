# LipaHub PHP SDK

The official PHP library for integrating LipaHub (Tanzania Mobile Money - M-Pesa, Tigo Pesa, Airtel Money, Halotel) into your PHP application.

## Installation

You can install this SDK directly from GitHub:

```bash
git clone https://github.com/BONIFACE6325/php-library.git
cd php-library
composer install
```

## Configuration

Create a `.env` file in the root of your project to store your production credentials securely:

```env
# LipaHub Configuration
LIPAHUB_ENV=production
LIPAHUB_API_KEY=your_live_api_key_here
LIPAHUB_API_SECRET=your_live_api_secret_here
```

Ensure your `.env` file is added to `.gitignore` so you don't commit your secrets.

## Usage

### 1. Initialize the SDK

For testing, you can use the `sandbox` environment. For production, load your `.env` variables.
Make sure you have installed a dotenv parser like `vlucas/phpdotenv`.

```php
<?php
require 'vendor/autoload.php';

use LipaHub\TzPay;
use Dotenv\Dotenv;

// Load .env variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Initialize SDK in Production mode
$tzpay = new TzPay([
    'environment' => $_ENV['LIPAHUB_ENV'],
    'apiKey'      => $_ENV['LIPAHUB_API_KEY'],
    'apiSecret'   => $_ENV['LIPAHUB_API_SECRET']
]);
```

### 2. Request a Payment (USSD Push)

```php
// Initiate USSD Push to the customer's phone
$response = $tzpay->requestPayment([
    'phone' => '255714542241', // Customer phone number
    'amount' => 1000,          // Amount in TZS
    'reference' => 'ORDER-' . time() // Your unique order ID
]);

if ($response['success']) {
    echo "Payment initiated successfully! Transaction ID: " . $response['transactionId'];
} else {
    echo "Error: " . $response['message'];
}
?>
```

### 3. Query Payment Status

You can check if the customer completed the PIN entry:

```php
$status = $tzpay->queryStatus('ORDER-123456');
echo "Status: " . $status['status']; // Returns SUCCESS, PENDING, or FAILED
```
