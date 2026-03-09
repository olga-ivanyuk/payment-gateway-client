<?php

declare(strict_types=1);

namespace Unit;

use Olgaivanyuk\PaymentGatewayClient\Security\HmacSigner;
use PHPUnit\Framework\TestCase;

final class HmacSignerTest extends TestCase
{
    public function testSignComputesExpectedSha256Hmac(): void
    {
        $data = [
            'transaction_id' => '12345',
            'amount' => '99.99',
            'currency' => 'USD',
        ];
        $secret = 'test_secret';

        $signer = new HmacSigner();
        $actual = $signer->sign($data, $secret);

        $expectedPayload = 'amount=99.99&currency=USD&transaction_id=12345';
        $expected = hash_hmac('sha256', $expectedPayload, $secret);

        self::assertSame($expected, $actual);
    }
}