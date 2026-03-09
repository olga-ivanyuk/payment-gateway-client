<?php

declare(strict_types=1);

namespace Olgaivanyuk\PaymentGatewayClient\Client;

use Dotenv\Dotenv;
use GuzzleHttp\Client;
use Olgaivanyuk\PaymentGatewayClient\Exception\GatewayException;
use Olgaivanyuk\PaymentGatewayClient\Security\HmacSigner;

final class GatewayClientFactory
{
    /**
     * @throws GatewayException
     */
    public static function fromEnv(?string $projectRoot = null): GatewayClient
    {
        $root = $projectRoot ?? getcwd();
        
        if ($root === false || $root === '') {
            throw new GatewayException('Unable to determine project root for .env loading.');
        }

        Dotenv::createImmutable($root)->safeLoad();

        $apiUrl = self::getOptionalEnv('API_URL');
        $secret = self::getRequiredEnv('HMAC_SECRET');
        $pemPath = self::resolvePath($root, self::getRequiredEnv('CLIENT_PEM_PATH'));
        $keyPassphrase = self::getRequiredEnv('CLIENT_KEY_PASSPHRASE');

        self::assertReadableFile($pemPath, 'CLIENT_PEM_PATH');

        $clientConfig = [
            'cert' => [$pemPath, $keyPassphrase],
            'verify' => true,
            'http_errors' => false,
        ];
        if ($apiUrl !== null) {
            $clientConfig['base_uri'] = $apiUrl;
        }

        $httpClient = new Client($clientConfig);

        return new GatewayClient($httpClient, new HmacSigner(), $secret);
    }

    /**
     * @throws GatewayException
     */
    private static function getRequiredEnv(string $key): string
    {
        $value = $_ENV[$key] ?? getenv($key);

        if (!is_string($value) || trim($value) === '') {
            throw new GatewayException(sprintf('Missing required env value: %s', $key));
        }

        return $value;
    }

    private static function resolvePath(string $root, string $path): string
    {
        if ($path[0] === DIRECTORY_SEPARATOR) {
            return $path;
        }

        return rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }

    private static function getOptionalEnv(string $key): ?string
    {
        $value = $_ENV[$key] ?? getenv($key);
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        return $value;
    }

    /**
     * @throws GatewayException
     */
    private static function assertReadableFile(string $path, string $envKey): void
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new GatewayException(sprintf('File from %s is not readable: %s', $envKey, $path));
        }
    }
}
