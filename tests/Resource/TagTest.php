<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Resource;

use BytesCommerce\Orgamax\Auth\StaticTokenProvider;
use BytesCommerce\Orgamax\Resource\Tag;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeHttpClient;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeResponseWithBody;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;

final class TagTest extends TestCase
{
    public function testListHitsTagsEndpoint(): void
    {
        $client = new FakeHttpClient();
        $psr17 = new Psr17Factory();
        $tokenProvider = new StaticTokenProvider('test-token');
        $requestBuilder = new RequestBuilder(
            requestFactory: $psr17,
            streamFactory: $psr17,
            tokenProvider: $tokenProvider,
            baseUrl: 'https://api.orgamax.de/openapi',
        );
        $responseHandler = new ResponseHandler($client);
        $tags = new Tag(
            requestBuilder: $requestBuilder,
            responseHandler: $responseHandler,
            jsonCodec: new JsonCodec(),
        );

        $client->enqueue(new FakeResponseWithBody(200, json_encode([
            'data' => [[
                'id' => 'g1',
                'name' => 'VIP',
            ]],
            'meta' => [],
        ], \JSON_THROW_ON_ERROR)));
        $result = $tags->list();

        self::assertNotEmpty($result->first());

        $sent = $client->sentRequests[0];
        self::assertSame('GET', $sent->getMethod());
        self::assertSame('/openapi/tags', $sent->getUri()->getPath());
    }
}
