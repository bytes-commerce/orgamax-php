<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Util;

use BytesCommerce\Orgamax\Exception\AuthenticationException;
use BytesCommerce\Orgamax\Exception\RateLimitException;
use BytesCommerce\Orgamax\Exception\ServerException;
use BytesCommerce\Orgamax\Exception\TransportException;
use Closure;
use Throwable;

final readonly class RetryHandler
{
    public function __construct(
        private int $maxAttempts,
        private int $baseDelayMs,
        private int $maxDelayMs,
    ) {
    }

    public static function default(): self
    {
        return new self(maxAttempts: 3, baseDelayMs: 200, maxDelayMs: 5_000);
    }

    /**
     * @template T
     *
     * @param Closure(): T $fn
     *
     * @return T
     */
    public function run(Closure $fn): mixed
    {
        $attempt = 0;
        while (true) {
            try {
                return $fn();
            } catch (RateLimitException $e) {
                $this->throwIfExhausted($e, ++$attempt);
                $delayMs = $e->hasRetryAfter()
                    ? $e->retryAfter() * 1_000
                    : $this->computeDelay($attempt);
            } catch (AuthenticationException|TransportException | ServerException $e) {
                $this->throwIfExhausted($e, ++$attempt);
                $delayMs = $this->computeDelay($attempt);
            }

            usleep($delayMs * 1_000);
        }
    }

    public function computeDelay(int $attempt): int
    {
        $delay = $this->baseDelayMs * (2 ** ($attempt - 1));

        return min($delay, $this->maxDelayMs);
    }

    private function throwIfExhausted(Throwable $last, int $attempt): void
    {
        if ($attempt > $this->maxAttempts) {
            throw $last;
        }
    }
}
