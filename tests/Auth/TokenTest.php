<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Auth;

use BytesCommerce\Orgamax\Auth\Token;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class TokenTest extends TestCase
{
    public function testExpiry(): void
    {
        $token = new Token('jwt', new DateTimeImmutable('2026-01-01 12:00:00'));

        self::assertFalse($token->isExpired(new DateTimeImmutable('2026-01-01 11:59:59')));
        self::assertTrue($token->isExpired(new DateTimeImmutable('2026-01-01 12:00:00')));
        self::assertTrue($token->isExpired(new DateTimeImmutable('2026-01-01 12:00:01')));
    }
}
