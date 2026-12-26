<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Exception;

use Throwable;

final class RateLimitException extends OrgaMaxException
{
    /**
     * @param array<string, mixed>  $responseBody
     * @param array<string, string> $responseHeaders
     */
    public function __construct(
        string $message,
        int $httpStatusCode,
        array $responseBody,
        array $responseHeaders,
        Throwable $previous,
    ) {
        parent::__construct($message, $httpStatusCode, $responseBody, $responseHeaders, $previous);
    }

    public function retryAfter(): int
    {
        foreach ($this->responseHeaders() as $name => $value) {
            if (strtolower((string) $name) === 'retry-after' && is_numeric($value)) {
                return max(0, (int) $value);
            }
        }

        return 0;
    }

    public function hasRetryAfter(): bool
    {
        return $this->retryAfter() > 0;
    }
}
