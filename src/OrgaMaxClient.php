<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax;

use BytesCommerce\Orgamax\Auth\CachedTokenProvider;
use BytesCommerce\Orgamax\Auth\InMemoryTokenCache;
use BytesCommerce\Orgamax\Auth\OrgaMaxAuthenticator;
use BytesCommerce\Orgamax\Auth\OrgaMaxTokenProvider;
use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\Resource\Article;
use BytesCommerce\Orgamax\Resource\Bookkeeping;
use BytesCommerce\Orgamax\Resource\Customer;
use BytesCommerce\Orgamax\Resource\DeliveryCondition;
use BytesCommerce\Orgamax\Resource\DeliveryNote;
use BytesCommerce\Orgamax\Resource\Expense;
use BytesCommerce\Orgamax\Resource\File;
use BytesCommerce\Orgamax\Resource\Invoice;
use BytesCommerce\Orgamax\Resource\Offer;
use BytesCommerce\Orgamax\Resource\Order;
use BytesCommerce\Orgamax\Resource\PayCondition;
use BytesCommerce\Orgamax\Resource\Setting;
use BytesCommerce\Orgamax\Resource\Supplier;
use BytesCommerce\Orgamax\Resource\Tag;
use BytesCommerce\Orgamax\Resource\Todo;
use BytesCommerce\Orgamax\Resource\User;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use BytesCommerce\Orgamax\Util\BaseUrl;
use BytesCommerce\Orgamax\Util\Pagination;
use Generator;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\SimpleCache\CacheInterface;
use Webmozart\Assert\Assert;

final readonly class OrgaMaxClient
{
    public const int DEFAULT_PAGE_SIZE = 50;

    private OrgaMaxAuthenticator $authenticator;

    private RequestBuilder $requestBuilder;

    private ResponseHandler $responseHandler;

    private JsonCodec $jsonCodec;

    public function __construct(
        string $apiKey,
        string $apiSecret,
        string $ownershipId,
        ClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        OrgaMaxTokenProvider $tokenProvider,
        string $baseUrl,
    ) {
        Assert::stringNotEmpty($apiKey, 'API key must not be empty.');
        Assert::notWhitespaceOnly($apiKey, 'API key must not be empty.');
        Assert::stringNotEmpty($apiSecret, 'API secret must not be empty.');
        Assert::notWhitespaceOnly($apiSecret, 'API secret must not be empty.');
        Assert::stringNotEmpty($ownershipId, 'Ownership id must not be empty.');
        Assert::notWhitespaceOnly($ownershipId, 'Ownership id must not be empty.');
        BaseUrl::assertValid($baseUrl);

        $this->authenticator = new OrgaMaxAuthenticator(
            apiKey: $apiKey,
            apiSecret: $apiSecret,
            httpClient: $httpClient,
            requestFactory: $requestFactory,
            streamFactory: $streamFactory,
            baseUrl: $baseUrl,
        );

        $this->requestBuilder = new RequestBuilder(
            requestFactory: $requestFactory,
            streamFactory: $streamFactory,
            tokenProvider: $tokenProvider,
            baseUrl: $baseUrl,
        );
        $this->responseHandler = new ResponseHandler($httpClient);
        $this->jsonCodec = new JsonCodec();
    }

    public static function builder(): OrgaMaxClientBuilder
    {
        return OrgaMaxClientBuilder::create();
    }

    public static function fromConfig(OrgaMaxConfig $config): self
    {
        $httpClient = $config->httpClient ?? Psr18ClientDiscovery::find();
        $requestFactory = $config->requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = $config->streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();

        $authenticator = new OrgaMaxAuthenticator(
            apiKey: $config->apiKey,
            apiSecret: $config->apiSecret,
            httpClient: $httpClient,
            requestFactory: $requestFactory,
            streamFactory: $streamFactory,
            baseUrl: $config->baseUrl,
        );

        $tokenProvider = $config->tokenProvider ?? CachedTokenProvider::withDefaultTtl(
            authenticator: $authenticator,
            ownershipId: $config->ownershipId,
            cache: $config->tokenCache ?? new InMemoryTokenCache(),
        );

        return new self(
            apiKey: $config->apiKey,
            apiSecret: $config->apiSecret,
            ownershipId: $config->ownershipId,
            httpClient: $httpClient,
            requestFactory: $requestFactory,
            streamFactory: $streamFactory,
            tokenProvider: $tokenProvider,
            baseUrl: $config->baseUrl,
        );
    }

    public static function create(
        string $apiKey,
        string $apiSecret,
        string $ownershipId,
        string $baseUrl = OrgaMaxConfig::DEFAULT_BASE_URL,
    ): self {
        return self::fromConfig(
            OrgaMaxConfig::default($apiKey, $apiSecret, $ownershipId)->withBaseUrl($baseUrl),
        );
    }

    public static function createWithCache(
        string $apiKey,
        string $apiSecret,
        string $ownershipId,
        CacheInterface $tokenCache,
        string $baseUrl = OrgaMaxConfig::DEFAULT_BASE_URL,
    ): self {
        return self::fromConfig(
            OrgaMaxConfig::default($apiKey, $apiSecret, $ownershipId)
                ->withBaseUrl($baseUrl)
                ->withTokenCache($tokenCache),
        );
    }

    public function articles(): Article
    {
        return new Article($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function bookkeepings(): Bookkeeping
    {
        return new Bookkeeping($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function customers(): Customer
    {
        return new Customer($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function deliveryConditions(): DeliveryCondition
    {
        return new DeliveryCondition($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function deliveryNotes(): DeliveryNote
    {
        return new DeliveryNote($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function expenses(): Expense
    {
        return new Expense($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function files(): File
    {
        return new File($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function invoices(): Invoice
    {
        return new Invoice($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function offers(): Offer
    {
        return new Offer($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function orders(): Order
    {
        return new Order($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function payConditions(): PayCondition
    {
        return new PayCondition($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function settings(): Setting
    {
        return new Setting($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function suppliers(): Supplier
    {
        return new Supplier($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function tags(): Tag
    {
        return new Tag($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function todos(): Todo
    {
        return new Todo($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function users(): User
    {
        return new User($this->requestBuilder, $this->responseHandler, $this->jsonCodec);
    }

    public function authenticator(): OrgaMaxAuthenticator
    {
        return $this->authenticator;
    }

    /**
     * @param callable(int, int): ListResponse $listCall
     *
     * @return Generator<int, array<string, mixed>, void, void>
     */
    public function paginate(callable $listCall, int $pageSize = self::DEFAULT_PAGE_SIZE): Generator
    {
        Assert::positiveInteger($pageSize, 'Page size must be positive.');

        return Pagination::walk($listCall, $pageSize);
    }
}
