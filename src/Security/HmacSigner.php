<?php

declare(strict_types=1);

namespace Olgaivanyuk\PaymentGatewayClient\Security;

class HmacSigner implements SignerInterface
{
    /**
     * @param array $data
     * @param string $secret
     * @return string
     */
    public function sign(array $data, string $secret): string
    {
        ksort($data);
        $payload = http_build_query($data);

        return hash_hmac('sha256', $payload, $secret);
    }
}
