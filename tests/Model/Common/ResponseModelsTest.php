<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Model\Common;

use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\Model\Common\Response;
use PHPUnit\Framework\TestCase;

final class ResponseModelsTest extends TestCase
{
    public function testResponseHandlesArraysAndScalarData(): void
    {
        $response = Response::fromArray([
            'data' => [[1, 2], [
                'nested' => [
                    'a' => 'b',
                ],
            ]],
            'meta' => [
                'status' => 'ok',
                'nested' => [
                    'x' => 1,
                ],
            ],
        ]);

        self::assertSame([1, 2], $response->first());
        self::assertSame('ok', $response->meta['status']);

        $scalar = Response::fromArray([
            'data' => 'invalid',
            'meta' => 'invalid',
        ]);
        self::assertSame([], $scalar->data);
        self::assertSame([], $scalar->first());
        self::assertSame([], $scalar->meta);
    }

    public function testListResponseCoercesValuesAndSkipsInvalidEntries(): void
    {
        $response = ListResponse::fromArray([
            'data' => [[
                'id' => 1,
            ], 'ignored', [
                3 => 'three',
            ]],
            'meta' => [
                'total' => '10',
                'limit' => 5.9,
                'offset' => 'bad',
            ],
        ]);

        self::assertCount(2, $response->items);
        self::assertSame(10, $response->total);
        self::assertSame(5, $response->limit);
        self::assertSame(0, $response->offset);

        $empty = ListResponse::fromArray([
            'data' => 'invalid',
            'meta' => 'invalid',
        ]);
        self::assertSame([], $empty->items);
        self::assertSame(0, $empty->total);
    }
}
