<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Fixtures\TestDouble;

use Exception;
use Psr\Http\Client\ClientExceptionInterface;

final class FakeClientException extends Exception implements ClientExceptionInterface
{
}
