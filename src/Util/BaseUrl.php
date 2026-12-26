<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Util;

use Webmozart\Assert\Assert;

final class BaseUrl
{
    public static function assertValid(string $baseUrl): void
    {
        Assert::stringNotEmpty($baseUrl, 'Base URL must not be empty.');
        Assert::true(trim($baseUrl) === $baseUrl, 'Base URL must not contain leading or trailing whitespace.');

        $parts = parse_url($baseUrl);
        Assert::true(is_array($parts), 'Base URL must be a valid URL.');

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        Assert::true($scheme !== '' && $host !== '', 'Base URL must contain a scheme and host.');
        Assert::null($parts['user'] ?? null, 'Base URL must not contain credentials.');
        Assert::null($parts['pass'] ?? null, 'Base URL must not contain credentials.');
        Assert::null($parts['query'] ?? null, 'Base URL must not contain a query string.');
        Assert::null($parts['fragment'] ?? null, 'Base URL must not contain a fragment.');

        if ($scheme === 'https') {
            return;
        }

        $isLoopback = in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true);
        Assert::true($scheme === 'http' && $isLoopback, 'Base URL must use HTTPS.');
    }
}
