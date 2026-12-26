<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Tests\Exception;

use BytesCommerce\Orgamax\Exception\AuthenticationException;
use BytesCommerce\Orgamax\Exception\NotFoundException;
use BytesCommerce\Orgamax\Exception\OrgaMaxException;
use BytesCommerce\Orgamax\Exception\OrgaMaxGenericException;
use BytesCommerce\Orgamax\Exception\RateLimitException;
use BytesCommerce\Orgamax\Exception\ServerException;
use BytesCommerce\Orgamax\Exception\ValidationException;
use BytesCommerce\Orgamax\Tests\Fixtures\TestDouble\FakeResponseWithBody;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class OrgaMaxExceptionTest extends TestCase
{
    public function testMapsStatusesAndExposesResponseData(): void
    {
        $cases = [
            401 => AuthenticationException::class,
            404 => NotFoundException::class,
            422 => ValidationException::class,
            429 => RateLimitException::class,
            500 => ServerException::class,
            418 => OrgaMaxGenericException::class,
        ];

        foreach ($cases as $status => $expected) {
            $response = new FakeResponseWithBody($status, json_encode([
                'message' => 'failure',
                'detail' => 'ignored',
            ], \JSON_THROW_ON_ERROR), [
                'X-Test' => 'one',
                'X-Second' => 'two',
            ]);

            $exception = OrgaMaxException::fromResponseWithThrowable($response, new RuntimeException('previous'));

            self::assertInstanceOf($expected, $exception);
            self::assertSame($status, $exception->httpStatusCode());
            self::assertSame('failure', $exception->getMessage());
            self::assertSame([
                'message' => 'failure',
                'detail' => 'ignored',
            ], $exception->responseBody());
            self::assertSame([
                'x-test' => 'one',
                'x-second' => 'two',
            ], $exception->responseHeaders());
            self::assertInstanceOf(RuntimeException::class, $exception->getPrevious());
        }
    }

    public function testFallsBackToTitleAndGenericMessage(): void
    {
        $title = OrgaMaxException::fromResponse(new FakeResponseWithBody(400, json_encode([
            'title' => 'bad request',
        ], \JSON_THROW_ON_ERROR)));
        self::assertSame('bad request', $title->getMessage());

        $inline = OrgaMaxException::fromResponse(new FakeResponseWithBody(400, json_encode([
            'error' => 'inline error',
        ], \JSON_THROW_ON_ERROR)));
        self::assertSame('inline error', $inline->getMessage());

        $detail = OrgaMaxException::fromResponse(new FakeResponseWithBody(400, json_encode([
            'detail' => 'detail error',
        ], \JSON_THROW_ON_ERROR)));
        self::assertSame('detail error', $detail->getMessage());

        $fallback = OrgaMaxException::fromResponse(new FakeResponseWithBody(400, 'not-json'));
        self::assertSame('OrgaMax API returned HTTP 400', $fallback->getMessage());
        self::assertSame([], $fallback->responseBody());
        self::assertSame([], $fallback->responseHeaders());
    }

    public function testEmptyBodyProducesEmptyBodyData(): void
    {
        $exception = OrgaMaxException::fromResponse(new FakeResponseWithBody(400, ''));

        self::assertSame('OrgaMax API returned HTTP 400', $exception->getMessage());
        self::assertSame([], $exception->responseBody());
    }
}
