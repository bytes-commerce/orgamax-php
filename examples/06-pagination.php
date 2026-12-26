<?php

declare(strict_types=1);











require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\Model\Common\ListResponse;
use BytesCommerce\Orgamax\OrgaMaxClient;
use BytesCommerce\Orgamax\OrgaMaxClient as Client;

$client = OrgaMaxClient::create(
    apiKey: getenv('ORGAMAX_API_KEY') ?: 'demo-key',
    apiSecret: getenv('ORGAMAX_API_SECRET') ?: 'demo-secret',
    ownershipId: getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership',
);


$emails = [];
foreach ($client->paginate(
    fn (int $limit, int $offset): ListResponse => $client->customers()->list(limit: $limit, offset: $offset),
    pageSize: 100,
) as $customer) {
    if (isset($customer['email'])) {
        $emails[] = $customer['email'];
    }
}

echo "Pulled " . count($emails) . " customer email addresses\n";


$orders = 0;
foreach ($client->paginate(
    fn (int $limit, int $offset): ListResponse => $client->orders()->list(limit: $limit, offset: $offset, filter: "orderDate>='2026-01-01'"),
    pageSize: 50,
) as $order) {
    ++$orders;
}

echo "Pulled {$orders} orders since 2026-01-01\n";








