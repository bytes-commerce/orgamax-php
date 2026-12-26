<?php

declare(strict_types=1);











require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\OrgaMaxClient;
use BytesCommerce\Orgamax\Util\RetryHandler;

$client = OrgaMaxClient::create(
    apiKey: getenv('ORGAMAX_API_KEY') ?: 'demo-key',
    apiSecret: getenv('ORGAMAX_API_SECRET') ?: 'demo-secret',
    ownershipId: getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership',
);


$retry = RetryHandler::default();

$invoice = $retry->run(static fn () => $client->invoices()->get(id: 'i-12345'));
echo "Got invoice after up to 3 attempts: " . $invoice->first()['number'] . "\n";


$fastRetry = new RetryHandler(
    maxAttempts: 5,
    baseDelayMs: 50,
    maxDelayMs: 1_000,
);

$page = $fastRetry->run(static fn () => $client->customers()->list(limit: 25, offset: 0));
echo "Listed customers after up to 5 attempts: " . count($page->items) . " rows\n";


echo "Backoff schedule for 3 attempts (200ms base, 5s cap):\n";
foreach (range(1, 3) as $attempt) {
    echo sprintf("  attempt %d -> %d ms\n", $attempt, $fastRetry->computeDelay($attempt));
}








