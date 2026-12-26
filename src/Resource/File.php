<?php

declare(strict_types=1);

namespace BytesCommerce\Orgamax\Resource;

use BytesCommerce\Orgamax\Model\Common\BinaryResponse;
use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\Model\Common\Response;
use BytesCommerce\Orgamax\Transport\JsonCodec;
use BytesCommerce\Orgamax\Transport\RequestBuilder;
use BytesCommerce\Orgamax\Transport\ResponseHandler;
use Webmozart\Assert\Assert;

final readonly class File
{
    public function __construct(
        private RequestBuilder $requestBuilder,
        private ResponseHandler $responseHandler,
        private JsonCodec $jsonCodec,
    ) {
    }

    public function analyze(string $id): Response
    {
        Assert::stringNotEmpty($id, 'File id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/file/'.RequestBuilder::encodePathSegment($id).'/analyze', []),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    public function delete(string $id): void
    {
        Assert::stringNotEmpty($id, 'File id must not be empty.');

        $this->responseHandler->send(
            $this->requestBuilder->buildDelete('/file/'.RequestBuilder::encodePathSegment($id)),
        );
    }

    public function download(string $id): BinaryResponse
    {
        Assert::stringNotEmpty($id, 'File id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/file/'.RequestBuilder::encodePathSegment($id), []),
        );

        return BinaryResponse::fromPsrResponse($response);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateMeta(string $id, array $payload): Response
    {
        Assert::stringNotEmpty($id, 'File id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPut('/file/'.RequestBuilder::encodePathSegment($id).'/meta', $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }

    public function info(string $id): Response
    {
        Assert::stringNotEmpty($id, 'File id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/file/'.RequestBuilder::encodePathSegment($id).'/meta', []),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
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
            $this->requestBuilder->buildGet('/file', $query),
        );

        return ListResponse::fromArray($this->jsonCodec->decode($response));
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function upload(array $payload): Response
    {
        $response = $this->responseHandler->send(
            $this->requestBuilder->buildPost('/file/upload', $payload),
        );

        return Response::fromArray($this->jsonCodec->decode($response));
    }
}
