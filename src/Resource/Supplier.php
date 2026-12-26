<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Resource;

use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\Model\Common\Response;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use Webmozart\Assert\Assert;

final readonly class Supplier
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
            $this->requestBuilder->buildPost('/supplier', $payload),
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
            $this->requestBuilder->buildGet('/supplier', $query),
        );

        return ListResponse::fromArray($this->jsonCodec->decode($response));
    }

    public function delete(string $id): void
    {
        Assert::stringNotEmpty($id, 'Supplier id must not be empty.');

        $this->responseHandler->send(
            $this->requestBuilder->buildDelete('/supplier/'.RequestBuilder::encodePathSegment($id)),
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(string $id, array $payload): Response
    {
        Assert::stringNotEmpty($id, 'Supplier id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPut('/supplier/'.RequestBuilder::encodePathSegment($id), $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    public function get(string $id): Response
    {
        Assert::stringNotEmpty($id, 'Supplier id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/supplier/'.RequestBuilder::encodePathSegment($id), []),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }
}
