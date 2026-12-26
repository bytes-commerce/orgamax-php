<?php

declare(strict_types=1);
















require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\OrgaMaxClient;
use Symfony\Component\Cache\Adapter\RedisAdapter;

$redis = new \Redis();
$redis->connect('127.0.0.1', 6379);

$cache = new RedisAdapter($redis, namespace: 'orgamax', defaultLifetime: 86_400);

$client = OrgaMaxClient::builder()
    ->withApiKey(getenv('ORGAMAX_API_KEY') ?: 'demo-key')
    ->withApiSecret(getenv('ORGAMAX_API_SECRET') ?: 'demo-secret')
    ->withOwnershipId(getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership')
    ->withTokenCache($cache)
    ->build();




$articles = $client->articles()->list(limit: 10, offset: 0);
echo "Fetched " . count($articles->items) . " articles using a cached token\n";












