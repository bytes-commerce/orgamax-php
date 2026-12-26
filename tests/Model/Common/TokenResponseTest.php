<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Model\Common;

use BytesCommerce\Orgamax\Model\Common\TokenResponse;
use PHPUnit\Framework\TestCase;

final class TokenResponseTest extends TestCase
{
    public function testParsesTokenAndExpiresIn(): void
    {
        $response = TokenResponse::fromArray([
            'token' => 'jwt',
            'expires_in' => 120,
        ]);

        self::assertSame('jwt', $response->bearerToken);
        self::assertSame(120, $response->expiresIn);
        self::assertGreaterThanOrEqual(time() + 120, $response->expiresAt);
    }

    public function testHandlesNumericStringAndMissingValues(): void
    {
        $numeric = TokenResponse::fromArray([
            'token' => 'jwt',
            'expires_in' => '60',
        ]);
        self::assertSame(60, $numeric->expiresIn);

        $missing = TokenResponse::fromArray([]);
        self::assertSame('', $missing->bearerToken);
        self::assertSame(0, $missing->expiresIn);
        self::assertSame(time(), $missing->expiresAt);
    }
}
