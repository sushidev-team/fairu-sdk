<?php

require __DIR__.'/../vendor/autoload.php';

use SushiDev\Fairu\Api\ApiOperations;
use SushiDev\Fairu\FairuClient;

$token = getenv('FAIRU_API_TOKEN') ?: throw new RuntimeException('Runtime access required');
$reads = ApiOperations::discover('FilesCursor');
$client = new FairuClient('https://api.fairu.app', $token);
$page = $client->api()->execute('fairuFilesCursor', ['first' => 25]);
$files = $page['data'] ?? [];
$next = ($page['pageInfo']['hasNextPage'] ?? false)
    ? $page['pageInfo']['endCursor'] : null;

echo count($files)." files\n";
