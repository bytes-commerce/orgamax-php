<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax;

use BytesCommerce\Orgamax\Auth\OrgaMaxTokenProvider;
use BytesCommerce\Orgamax\Auth\StaticTokenProvider;
use BytesCommerce\Orgamax\Util\BaseUrl;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\SimpleCache\CacheInterface;
use Webmozart\Assert\Assert;

final class OrgaMaxClientBuilder
{
    private string $apiKey = '';

    private string $apiSecret = '';

    private string $ownershipId = '';

    private string $baseUrl = OrgaMaxConfig::DEFAULT_BASE_URL;

    private ?ClientInterface $httpClient = null;

    private ?RequestFactoryInterface $requestFactory = null;

    private ?StreamFactoryInterface $streamFactory = null;

    private ?CacheInterface $tokenCache = null;

    private ?OrgaMaxTokenProvider $tokenProvider = null;

    public static function create(): self
    {
        return new self();
    }

    public function withApiKey(string $apiKey): self
    {
        Assert::stringNotEmpty($apiKey, 'API key must not be empty.');
        Assert::notWhitespaceOnly($apiKey, 'API key must not be empty.');

        $this->apiKey = $apiKey;

        return $this;
    }

    public function withApiSecret(string $apiSecret): self
    {
        Assert::stringNotEmpty($apiSecret, 'API secret must not be empty.');
        Assert::notWhitespaceOnly($apiSecret, 'API secret must not be empty.');

        $this->apiSecret = $apiSecret;

        return $this;
    }

    public function withOwnershipId(string $ownershipId): self
    {
        Assert::stringNotEmpty($ownershipId, 'Ownership id must not be empty.');
        Assert::notWhitespaceOnly($ownershipId, 'Ownership id must not be empty.');

        $this->ownershipId = $ownershipId;

        return $this;
    }

    public function withBaseUrl(string $baseUrl): self
    {
        BaseUrl::assertValid($baseUrl);

        $this->baseUrl = $baseUrl;

        return $this;
    }

    public function withHttpClient(ClientInterface $httpClient): self
    {
        $this->httpClient = $httpClient;

        return $this;
    }

    public function withRequestFactory(RequestFactoryInterface $requestFactory): self
    {
        $this->requestFactory = $requestFactory;

        return $this;
    }

    public function withStreamFactory(StreamFactoryInterface $streamFactory): self
    {
        $this->streamFactory = $streamFactory;

        return $this;
    }

    public function withTokenCache(CacheInterface $tokenCache): self
    {
        $this->tokenCache = $tokenCache;

        return $this;
    }

    public function withTokenProvider(OrgaMaxTokenProvider $tokenProvider): self
    {
        $this->tokenProvider = $tokenProvider;

        return $this;
    }

    public function withStaticToken(string $bearerToken): self
    {
        return $this->withTokenProvider(new StaticTokenProvider($bearerToken));
    }

    public function toConfig(): OrgaMaxConfig
    {
        $this->assertRequired();

        return new OrgaMaxConfig(
            apiKey: $this->apiKey,
            apiSecret: $this->apiSecret,
            ownershipId: $this->ownershipId,
            baseUrl: $this->baseUrl,
            httpClient: $this->httpClient,
            requestFactory: $this->requestFactory,
            streamFactory: $this->streamFactory,
            tokenCache: $this->tokenCache,
            tokenProvider: $this->tokenProvider,
        );
    }

    public function build(): OrgaMaxClient
    {
        return OrgaMaxClient::fromConfig($this->toConfig());
    }

    private function assertRequired(): void
    {
        Assert::stringNotEmpty($this->apiKey, 'API key must be set on the builder.');
        Assert::stringNotEmpty($this->apiSecret, 'API secret must be set on the builder.');
        Assert::stringNotEmpty($this->ownershipId, 'Ownership id must be set on the builder.');
    }
}
