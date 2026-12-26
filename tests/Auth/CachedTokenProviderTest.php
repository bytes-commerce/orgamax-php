<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Auth;

use BytesCommerce\Orgamax\Auth\CachedTokenProvider;
use BytesCommerce\Orgamax\Auth\InMemoryTokenCache;
use BytesCommerce\Orgamax\Auth\OrgaMaxAuthenticator;
use BytesCommerce\Orgamax\Auth\StaticTokenProvider;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeHttpClient;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeResponseWithBody;
use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

#[CoversClass(CachedTokenProvider::class)]
final class CachedTokenProviderTest extends TestCase
{
    public function testFetchesTokenFromAuthenticatorOnFirstCall(): void
    {
        $client = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $authenticator = new OrgaMaxAuthenticator(
            apiKey: 'k',
            apiSecret: 's',
            httpClient: $client,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://api.orgamax.de/openapi',
        );

        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'first-jwt',
            'expires_in' => 86400,
        ], \JSON_THROW_ON_ERROR)));

        $provider = CachedTokenProvider::withDefaultTtl(
            authenticator: $authenticator,
            ownershipId: 'ownership-1',
            cache: new InMemoryTokenCache(),
        );

        self::assertSame('first-jwt', $provider->bearerToken());
        self::assertCount(1, $client->sentRequests);
    }

    public function testReturnsCachedTokenOnSubsequentCalls(): void
    {
        $client = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $authenticator = new OrgaMaxAuthenticator(
            apiKey: 'k',
            apiSecret: 's',
            httpClient: $client,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://api.orgamax.de/openapi',
        );

        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'cached-jwt',
            'expires_in' => 86400,
        ], \JSON_THROW_ON_ERROR)));

        $provider = CachedTokenProvider::withDefaultTtl(
            authenticator: $authenticator,
            ownershipId: 'ownership-2',
            cache: new InMemoryTokenCache(),
        );

        $first = $provider->bearerToken();
        $second = $provider->bearerToken();
        $third = $provider->bearerToken();

        self::assertSame('cached-jwt', $first);
        self::assertSame($first, $second);
        self::assertSame($first, $third);
        self::assertCount(1, $client->sentRequests, 'Authenticator should only be called once');
    }

    public function testInvalidateForcesReAuthentication(): void
    {
        $client = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $authenticator = new OrgaMaxAuthenticator(
            apiKey: 'k',
            apiSecret: 's',
            httpClient: $client,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://api.orgamax.de/openapi',
        );

        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'first',
            'expires_in' => 86400,
        ], \JSON_THROW_ON_ERROR)));
        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'second',
            'expires_in' => 86400,
        ], \JSON_THROW_ON_ERROR)));

        $provider = CachedTokenProvider::withDefaultTtl(
            authenticator: $authenticator,
            ownershipId: 'ownership-3',
            cache: new InMemoryTokenCache(),
        );

        self::assertSame('first', $provider->bearerToken());
        $provider->invalidate();
        self::assertSame('second', $provider->bearerToken());
        self::assertCount(2, $client->sentRequests);
    }

    public function testCacheIsScopedByBaseUrlAndCredentials(): void
    {
        $clientA = new FakeHttpClient();
        $clientB = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $cache = new InMemoryTokenCache();

        $authenticatorA = new OrgaMaxAuthenticator(
            apiKey: 'key-a',
            apiSecret: 'secret-a',
            httpClient: $clientA,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://a.example/openapi',
        );
        $authenticatorB = new OrgaMaxAuthenticator(
            apiKey: 'key-b',
            apiSecret: 'secret-b',
            httpClient: $clientB,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://b.example/openapi',
        );

        $clientA->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'jwt-a',
        ], \JSON_THROW_ON_ERROR)));
        $clientB->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'jwt-b',
        ], \JSON_THROW_ON_ERROR)));

        $providerA = CachedTokenProvider::withDefaultTtl($authenticatorA, 'ownership-shared', $cache);
        $providerB = CachedTokenProvider::withDefaultTtl($authenticatorB, 'ownership-shared', $cache);

        self::assertSame('jwt-a', $providerA->bearerToken());
        self::assertSame('jwt-b', $providerB->bearerToken());
        self::assertSame('jwt-a', $providerA->bearerToken());
        self::assertCount(1, $clientA->sentRequests);
        self::assertCount(1, $clientB->sentRequests);
    }

    public function testInvalidCachedEntryForcesReAuthentication(): void
    {
        $client = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $cache = new InMemoryTokenCache();
        $authenticator = new OrgaMaxAuthenticator(
            apiKey: 'k',
            apiSecret: 's',
            httpClient: $client,
            requestFactory: $psr17,
            streamFactory: $psr17,
            baseUrl: 'https://api.orgamax.de/openapi',
        );

        $provider = CachedTokenProvider::withDefaultTtl($authenticator, 'ownership-invalid', $cache);
        $cacheKey = (new ReflectionProperty(CachedTokenProvider::class, 'cacheKey'))->getValue($provider);
        self::assertIsString($cacheKey);
        $cache->set($cacheKey, [
            'token' => 'stale',
            'expires_at' => 'not-a-date',
        ]);

        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'token' => 'fresh-jwt',
        ], \JSON_THROW_ON_ERROR)));

        self::assertSame('fresh-jwt', $provider->bearerToken());
        self::assertCount(1, $client->sentRequests);
    }

    public function testStaticProviderReturnsStaticToken(): void
    {
        $provider = new StaticTokenProvider('static-jwt');
        self::assertSame('static-jwt', $provider->bearerToken());
        $provider->update('rotated-jwt');
        self::assertSame('rotated-jwt', $provider->bearerToken());
        $provider->invalidate();
        self::assertSame('rotated-jwt', $provider->bearerToken());
    }
}
