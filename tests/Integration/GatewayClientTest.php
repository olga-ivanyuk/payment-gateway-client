<?php

declare(strict_types=1);

namespace Integration;

use Dotenv\Dotenv;
use Olgaivanyuk\PaymentGatewayClient\Client\GatewayClientFactory;
use Olgaivanyuk\PaymentGatewayClient\Exception\GatewayException;
use PHPUnit\Framework\TestCase;
use Throwable;

final class GatewayClientTest extends TestCase
{
    /**
     * @throws GatewayException
     */
    public function testSendWithMutualTlsReturnsResponseBody(): void
    {
        $projectRoot = dirname(__DIR__, 2);
        $envPath = $projectRoot . '/.env';

        if (!is_file($envPath)) {
            self::markTestSkipped('.env file is not configured for integration test.');
        }

        Dotenv::createImmutable($projectRoot)->safeLoad();

        $apiUrl = $this->readEnv('API_URL');
        $pemPath = $this->readEnv('CLIENT_PEM_PATH');
        $secret = $this->readEnv('HMAC_SECRET');
        $passphrase = $this->readEnv('CLIENT_KEY_PASSPHRASE');

        if (
            $apiUrl === null ||
            $pemPath === null ||
            $secret === null ||
            $passphrase === null
        ) {
            self::markTestSkipped('Required .env values are missing for integration test.');
        }

        $resolvedPemPath = $this->resolvePath($projectRoot, $pemPath);
        if (!is_readable($resolvedPemPath)) {
            self::markTestSkipped('Client PEM file is not readable.');
        }

        $client = GatewayClientFactory::fromEnv($projectRoot);

        $data = [
            'transaction_id' => '12345',
            'amount' => '99.99',
            'currency' => 'USD',
        ];

        try {
            $responseBody = $client->send($apiUrl, $data);
        } catch (Throwable $throwable) {
            self::fail('Integration request failed: ' . $throwable->getMessage());
        }

        self::assertNotSame('', trim($responseBody), 'Response body should not be empty for successful GET request.');
        self::assertStringContainsString(
            'client.badssl.com',
            strtolower($responseBody),
            'Response body does not contain expected marker from client.badssl.com.'
        );
    }

    private function readEnv(string $key): ?string
    {
        $value = $_ENV[$key] ?? getenv($key);
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        return $value;
    }

    private function resolvePath(string $projectRoot, string $path): string
    {
        if ($path[0] === DIRECTORY_SEPARATOR) {
            return $path;
        }

        return rtrim($projectRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }
}