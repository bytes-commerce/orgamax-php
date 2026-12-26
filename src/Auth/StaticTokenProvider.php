<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Auth;

use Override;
use Webmozart\Assert\Assert;

final class StaticTokenProvider implements OrgaMaxTokenProvider
{
    private string $bearerToken;

    public function __construct(string $bearerToken)
    {
        Assert::stringNotEmpty($bearerToken, 'Bearer token must not be empty.');
        Assert::notWhitespaceOnly($bearerToken, 'Bearer token must not be empty.');
        $this->bearerToken = $bearerToken;
    }

    #[Override]
    public function bearerToken(): string
    {
        return $this->bearerToken;
    }

    #[Override]
    public function invalidate(): void
    {
    }

    public function update(string $bearerToken): void
    {
        Assert::stringNotEmpty($bearerToken, 'Bearer token must not be empty.');
        Assert::notWhitespaceOnly($bearerToken, 'Bearer token must not be empty.');
        $this->bearerToken = $bearerToken;
    }
}
