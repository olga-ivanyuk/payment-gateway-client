<?php

declare(strict_types=1);

namespace Olgaivanyuk\PaymentGatewayClient\Security;

interface SignerInterface
{
    /**
     * Generates a signature for data
     *
     * @param array $data
     * @param string $secret
     * @return string
     */
    public function sign(array $data, string $secret): string;
}