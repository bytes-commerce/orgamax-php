<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Auth;

use BytesCommerce\Orgamax\Auth\InMemoryTokenCache;
use PHPUnit\Framework\TestCase;

final class InMemoryTokenCacheTest extends TestCase
{
    public function testFullPsr16Surface(): void
    {
        $cache = new InMemoryTokenCache();

        self::assertFalse($cache->has('a'));
        self::assertSame('default', $cache->get('a', 'default'));
        self::assertTrue($cache->set('a', [
            'token' => 'one',
        ], 60));
        self::assertTrue($cache->has('a'));
        self::assertSame([
            'token' => 'one',
        ], $cache->get('a'));

        self::assertTrue($cache->setMultiple([
            'b' => 'two',
            'c' => 'three',
        ]));
        self::assertSame([
            'a' => [
                'token' => 'one',
            ],
            'b' => 'two',
            'missing' => 'fallback',
        ], $cache->getMultiple(['a', 'b', 'missing'], 'fallback'));

        self::assertTrue($cache->delete('a'));
        self::assertFalse($cache->delete('missing'));
        self::assertTrue($cache->deleteMultiple(['b', 'c']));
        self::assertFalse($cache->has('b'));
        self::assertFalse($cache->has('c'));

        $cache->set('d', 'four');
        self::assertTrue($cache->clear());
        self::assertFalse($cache->has('d'));
    }
}
