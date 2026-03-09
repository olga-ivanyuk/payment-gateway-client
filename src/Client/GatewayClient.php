<?php

declare(strict_types=1);

namespace Olgaivanyuk\PaymentGatewayClient\Client;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Olgaivanyuk\PaymentGatewayClient\Exception\GatewayException;
use Olgaivanyuk\PaymentGatewayClient\Security\SignerInterface;

readonly class GatewayClient
{
    public function __construct(
        private ClientInterface $httpClient,
        private SignerInterface $signer,
        private string          $secret
    ) {}

    /**
     * @throws GuzzleException
     * @throws GatewayException
     */
    public function send(string $url, array $data): string
    {
        $signature = $this->signer->sign($data, $this->secret);
        $response = $this->httpClient->request('GET', $url, [
            'query' => $data,
            'headers' => [
                'X-Signature' => $signature,
            ]
        ]);

        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            throw GatewayException::fromHttpResponse($url, $response);
        }

        return (string) $response->getBody();
    }
}