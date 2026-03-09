<?php

declare(strict_types=1);

namespace Olgaivanyuk\PaymentGatewayClient\Exception;

use Exception;
use Psr\Http\Message\ResponseInterface;

final class GatewayException extends Exception
{
    private ?int $statusCode = null;
    private ?string $reasonPhrase = null;
    private ?string $requestUrl = null;
    private ?string $responseBodyPreview = null;

    public static function fromHttpResponse(
        string $requestUrl,
        ResponseInterface $response,
        int $bodyPreviewLimit = 500
    ): self {
        $statusCode = $response->getStatusCode();
        $reasonPhrase = $response->getReasonPhrase();
        $bodyPreview = self::buildBodyPreview((string) $response->getBody(), $bodyPreviewLimit);

        $message = sprintf(
            'Gateway request failed. status=%d reason="%s" url="%s" body="%s"',
            $statusCode,
            $reasonPhrase,
            $requestUrl,
            $bodyPreview
        );

        $exception = new self($message);
        $exception->statusCode = $statusCode;
        $exception->reasonPhrase = $reasonPhrase;
        $exception->requestUrl = $requestUrl;
        $exception->responseBodyPreview = $bodyPreview;

        return $exception;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getReasonPhrase(): ?string
    {
        return $this->reasonPhrase;
    }

    public function getRequestUrl(): ?string
    {
        return $this->requestUrl;
    }

    public function getResponseBodyPreview(): ?string
    {
        return $this->responseBodyPreview;
    }

    private static function buildBodyPreview(string $body, int $limit): string
    {
        $normalized = trim(preg_replace('/\s+/', ' ', $body) ?? '');
        if ($normalized === '') {
            return '[empty]';
        }

        if (strlen($normalized) <= $limit) {
            return $normalized;
        }

        return substr($normalized, 0, $limit) . '... [truncated]';
    }
}