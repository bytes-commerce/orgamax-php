<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Transport;

use BytesCommerce\Orgamax\Auth\StaticTokenProvider;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

final class RequestBuilderTest extends TestCase
{
    public function testBuildsAllRequestKindsAndQueryEncoding(): void
    {
        $psr17 = new Psr17Factory();
        $builder = new RequestBuilder($psr17, $psr17, new StaticTokenProvider('token'), 'https://api.example/openapi');

        self::assertSame('https://api.example/openapi', $builder->baseUrl());

        $get = $builder->buildGet('/items', [
            'limit' => 10,
            'active' => true,
            'empty' => null,
            'name' => 'a b',
        ]);
        self::assertSame('/openapi/items', $get->getUri()->getPath());
        self::assertSame('limit=10&active=true&name=a%20b', $get->getUri()->getQuery());
        self::assertSame('Bearer token', $get->getHeaderLine('Authorization'));

        $post = $builder->buildPost('/items', [
            'name' => 'one',
        ]);
        self::assertSame('POST', $post->getMethod());
        self::assertSame('application/json', $post->getHeaderLine('Content-Type'));
        self::assertSame('{"name":"one"}', (string) $post->getBody());

        $put = $builder->buildPut('/items/1', [
            'name' => 'two',
        ]);
        self::assertSame('PUT', $put->getMethod());
        self::assertSame('{"name":"two"}', (string) $put->getBody());

        $delete = $builder->buildDelete('/items/1');
        self::assertSame('DELETE', $delete->getMethod());

        $deleteWithBody = $builder->buildDeleteWithBody('/items/1', [
            'force' => false,
        ]);
        self::assertSame('DELETE', $deleteWithBody->getMethod());
        self::assertSame('force=false', $deleteWithBody->getUri()->getQuery());
    }

    public function testEmptyQueryIsOmitted(): void
    {
        $psr17 = new Psr17Factory();
        $builder = new RequestBuilder($psr17, $psr17, new StaticTokenProvider('token'), 'https://api.example/openapi');

        $request = $builder->buildGet('/items', [
            'empty' => null,
        ]);

        self::assertStringNotContainsString('?', (string) $request->getUri());
    }

    public function testEncodingRejectsEmptySegment(): void
    {
        $this->expectException(InvalidArgumentException::class);

        RequestBuilder::encodePathSegment('');
    }

    public function testBuildRejectsEmptyPath(): void
    {
        $psr17 = new Psr17Factory();
        $builder = new RequestBuilder($psr17, $psr17, new StaticTokenProvider('token'), 'https://api.example/openapi');

        $this->expectException(InvalidArgumentException::class);
        $builder->buildGet('', []);
    }
}
