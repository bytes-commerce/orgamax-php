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

final readonly class Offer
{
    public function __construct(
        private RequestBuilder $requestBuilder,
        private ResponseHandler $responseHandler,
        private JsonCodec $jsonCodec,
    ) {
    }

    public function downloadDocument(string $id): BinaryResponse
    {
        Assert::stringNotEmpty($id, 'Offer id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/offer/document/'.RequestBuilder::encodePathSegment($id), []),
        );

        return BinaryResponse::fromPsrResponse($response);
    }

    public function get(string $id): Response
    {
        Assert::stringNotEmpty($id, 'Offer id must not be empty.');

        $response = $this->responseHandler->send(
            $this->requestBuilder->buildGet('/offer/'.RequestBuilder::encodePathSegment($id), []),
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
            $this->requestBuilder->buildGet('/offer', $query),
        );

        return ListResponse::fromArray($this->jsonCodec->decode($response));
    }
}
