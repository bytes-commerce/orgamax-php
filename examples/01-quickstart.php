<?php

declare(strict_types=1);










require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\OrgaMaxClient;
use BytesCommerce\Orgamax\OrgaMaxConfig;

$apiKey = getenv('ORGAMAX_API_KEY') ?: 'demo-key';
$apiSecret = getenv('ORGAMAX_API_SECRET') ?: 'demo-secret';
$ownershipId = getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership';


$client = OrgaMaxClient::builder()
    ->withApiKey($apiKey)
    ->withApiSecret($apiSecret)
    ->withOwnershipId($ownershipId)
    ->build();












echo "Client ready. Resources you can reach:\n";
foreach (['articles', 'customers', 'orders', 'invoices', 'suppliers'] as $name) {
    $resource = $client->{$name}();
    echo sprintf("  - \$client->%s() : %s\n", $name, $resource::class);
}
