<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Resource;

use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\Model\Common\Response;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use Webmozart\Assert\Assert;

final readonly class Article
{
    public function __construct(
        private RequestBuilder $requestBuilder,
        private ResponseHandler $responseHandler,
        private JsonCodec $jsonCodec,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Response
    {
        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPost('/article/', $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function upsert(array $payload, string $id = ''): Response
    {
        if ($id !== '') {
            return $this->update($id, $payload);
        }

        return $this->create($payload);
    }

    public function list(int $limit = 50, int $offset = 0, string $filter = ''): ListResponse
    {
        Assert::positiveInteger($limit, 'Limit must be positive.');
        Assert::greaterThanEq($offset, 0, 'Offset must not be negative.');
        $query = [
            'limit' => $limit,
            'offset' => $offset,
        ];
        if ($filter !== '') {
            $query['filter'] = $filter;
        }

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/article/', $query),
        );

        return ListResponse::fromArray($this->jsonCodec->decode($response));
    }

    public function get(string $id): Response
    {
        Assert::stringNotEmpty($id, 'Article id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/article/'.RequestBuilder::encodePathSegment($id), []),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(string $id, array $payload): Response
    {
        Assert::stringNotEmpty($id, 'Article id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPut('/article/'.RequestBuilder::encodePathSegment($id), $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    public function delete(string $id): void
    {
        Assert::stringNotEmpty($id, 'Article id must not be empty.');

        $this->responseHandler->send(
            $this->requestBuilder->buildDelete('/article/'.RequestBuilder::encodePathSegment($id)),
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createSetting(array $payload): Response
    {
        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPost('/setting/article', $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }
}
