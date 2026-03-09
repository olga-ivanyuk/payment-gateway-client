# Payment Gateway Client (mTLS + HMAC)

Simple PHP Composer package that sends signed GET requests over mTLS.

## Requirements

- PHP 8.3+
- Composer
- Client certificate file (`.pem`) for mTLS

## Installation

```bash
composer install
```

## Configuration

1. Copy `.env.example` to `.env`.
2. Put your certificate file locally (recommended path: `certs/badssl.com-client.pem`).
3. Fill `.env` values:

```dotenv
API_URL=https://client.badssl.com
CLIENT_PEM_PATH=certs/badssl.com-client.pem
CLIENT_KEY_PASSPHRASE=badssl.com
HMAC_SECRET=test_secret
```

## Usage Example

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Olgaivanyuk\PaymentGatewayClient\Client\GatewayClientFactory;

$client = GatewayClientFactory::fromEnv(__DIR__);

$response = $client->send('https://client.badssl.com/', [
    'transaction_id' => '12345',
    'amount' => '99.99',
    'currency' => 'USD',
]);

echo $response;
```

## Run Tests

```bash
./vendor/bin/phpunit
```

- Unit test validates HMAC computation.
- Integration test sends a real GET request via mTLS (requires valid local `.env` and cert file).
