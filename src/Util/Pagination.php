<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Util;

use BytesCommerce\Orgamax\Model\Common\ListResponse;
use Generator;
use Webmozart\Assert\Assert;

final class Pagination
{
    /**
     * @param callable(int, int): ListResponse $listCall
     *
     * @return Generator<int, array<string, mixed>, void, void>
     */
    public static function walk(callable $listCall, int $pageSize): Generator
    {
        Assert::positiveInteger($pageSize, 'Page size must be positive.');

        $offset = 0;
        while (true) {
            $page = $listCall($pageSize, $offset);
            $items = $page->items;
            $count = count($items);
            if ($count === 0) {
                return;
            }

            foreach ($items as $item) {
                yield $item;
            }

            $offset += $count;

            if ($count < $pageSize || $offset >= $page->total) {
                return;
            }
        }
    }
}
