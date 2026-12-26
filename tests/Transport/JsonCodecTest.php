<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Transport;

use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeResponseWithBody;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use JsonException;
use PHPUnit\Framework\TestCase;

final class JsonCodecTest extends TestCase
{
    public function testDecodesEmptyAndValidPayloads(): void
    {
        $codec = new JsonCodec();

        self::assertSame([], $codec->decode(new FakeResponseWithBody(200, '')));
        self::assertSame([1, 2], $codec->decode(new FakeResponseWithBody(200, '[1,2]')));
        self::assertSame([
            'a' => 'b',
        ], $codec->decode(new FakeResponseWithBody(200, '{"a":"b"}')));
    }

    public function testNonArrayPayloadBecomesEmptyArray(): void
    {
        $codec = new JsonCodec();

        self::assertSame([], $codec->decode(new FakeResponseWithBody(200, 'null')));
        self::assertSame([], $codec->decode(new FakeResponseWithBody(200, '"text"')));
        self::assertSame([], $codec->decode(new FakeResponseWithBody(200, '42')));
    }

    public function testMalformedJsonThrows(): void
    {
        $this->expectException(JsonException::class);

        new JsonCodec()->decode(new FakeResponseWithBody(200, '{invalid'));
    }

    public function testResponseStatus(): void
    {
        $codec = new JsonCodec();

        self::assertSame(201, $codec->responseStatus([
            'meta' => [
                'status' => 201,
            ],
        ]));
        self::assertSame(0, $codec->responseStatus([]));
        self::assertSame(0, $codec->responseStatus([
            'meta' => [
                'status' => '201',
            ],
        ]));
        self::assertSame(0, $codec->responseStatus([
            'meta' => 'invalid',
        ]));
        self::assertSame(0, $codec->responseStatus([
            'meta' => [
                'status' => 2.5,
            ],
        ]));
    }
}
