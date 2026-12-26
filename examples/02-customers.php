<?php

declare(strict_types=1);










require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\OrgaMaxClient;

$client = OrgaMaxClient::create(
    apiKey: getenv('ORGAMAX_API_KEY') ?: 'demo-key',
    apiSecret: getenv('ORGAMAX_API_SECRET') ?: 'demo-secret',
    ownershipId: getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership',
);


$created = $client->customers()->create([
    'customer' => [
        'name'           => 'ACME GmbH',
        'customerNumber' => 'C-1001',
        'email'          => 'buchhaltung@acme.example',
        'addresses' => [[
            'street'      => 'Musterstr. 12',
            'zip'         => '12345',
            'city'        => 'Berlin',
            'countryCode' => 'DE',
        ]],
    ],
]);

$customerId = $created->first()['id'] ?? null;
echo "Created customer id={$customerId}\n";


$customer = $client->customers()->get($customerId);
echo "Fetched: " . $customer->first()['name'] . "\n";


$client->customers()->update($customerId, [
    'customer' => ['email' => 'neu@acme.example'],
]);
echo "Updated email address\n";


$client->customers()->upsert(
    payload: ['customer' => ['name' => 'ACME GmbH']],
    id: $customerId,
);
echo "Upsert (update) succeeded\n";


$page = $client->customers()->list(limit: 25, offset: 0);
echo sprintf(
    "Page 1: %d of %d customers\n",
    count($page->items),
    $page->total,
);
