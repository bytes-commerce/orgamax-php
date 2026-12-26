<?php

declare(strict_types=1);











require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\Exception\AuthenticationException;
use BytesCommerce\Orgamax\Exception\NotFoundException;
use BytesCommerce\Orgamax\Exception\OrgaMaxException;
use BytesCommerce\Orgamax\Exception\RateLimitException;
use BytesCommerce\Orgamax\Exception\ServerException;
use BytesCommerce\Orgamax\Exception\TransportException;
use BytesCommerce\Orgamax\Exception\ValidationException;
use BytesCommerce\Orgamax\OrgaMaxClient;

$client = OrgaMaxClient::create(
    apiKey: getenv('ORGAMAX_API_KEY') ?: 'demo-key',
    apiSecret: getenv('ORGAMAX_API_SECRET') ?: 'demo-secret',
    ownershipId: getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership',
);

try {
    $invoice = $client->invoices()->get(id: 'i-does-not-exist');
} catch (AuthenticationException $e) {


    echo "Auth failed: {$e->getMessage()}\n";

} catch (RateLimitException $e) {



    $wait = $e->hasRetryAfter() ? $e->retryAfter() : 5;
    echo "Rate limited, sleeping {$wait}s then retry\n";
    sleep($wait);

} catch (NotFoundException $e) {


    echo "Not found (HTTP {$e->httpStatusCode()}): {$e->getMessage()}\n";

} catch (ValidationException $e) {


    echo "Validation failed: " . json_encode($e->responseBody()) . "\n";

} catch (ServerException $e) {


    echo "Server error (HTTP {$e->httpStatusCode()})\n";

} catch (TransportException $e) {


    echo "Network problem: {$e->getMessage()}\n";

} catch (OrgaMaxException $e) {


    echo "API error {$e->httpStatusCode()}: {$e->getMessage()}\n";
}
