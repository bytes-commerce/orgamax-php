<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Model\Common;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

final readonly class BinaryResponse
{
    public function __construct(
        public int $statusCode,
        public string $contentType,
        public StreamInterface $body,
    ) {
    }

    public static function fromPsrResponse(ResponseInterface $response): self
    {
        return new self(
            statusCode: $response->getStatusCode(),
            contentType: $response->getHeaderLine('Content-Type'),
            body: $response->getBody(),
        );
    }

    public function toString(): string
    {
        return (string) $this->body;
    }
}
