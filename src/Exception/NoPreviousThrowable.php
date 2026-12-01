<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Exception;

use RuntimeException;

final class NoPreviousThrowable extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('No previous throwable.');
    }
}
