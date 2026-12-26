<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Transport;

use BytesCommerce\Orgamax\Exception\OrgaMaxException;
use BytesCommerce\Orgamax\Exception\TransportException;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeClientException;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeHttpClient;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeResponseWithBody;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;

final class ResponseHandlerTest extends TestCase
{
    public function testWrapsClientException(): void
    {
        $client = new FakeHttpClient();
        $client->enqueue(new FakeClientException());
        $request = (new Psr17Factory())->createRequest('GET', 'https://example.com');

        $this->expectException(TransportException::class);
        new ResponseHandler($client)->send($request);
    }

    public function testThrowsOnNon2xx(): void
    {
        $client = new FakeHttpClient();
        $client->enqueue(new FakeResponseWithBody(503, '{"message":"down"}'));
        $request = (new Psr17Factory())->createRequest('GET', 'https://example.com');

        $this->expectException(OrgaMaxException::class);
        new ResponseHandler($client)->send($request);
    }

    public function testReturnsSuccessfulResponse(): void
    {
        $client = new FakeHttpClient();
        $response = new FakeResponseWithBody(204, '');
        $client->enqueue($response);
        $request = (new Psr17Factory())->createRequest('GET', 'https://example.com');

        self::assertSame($response, new ResponseHandler($client)->send($request));
    }
}
