<?php

require __DIR__.'/../vendor/autoload.php';

use SushiDev\Fairu\Api\ApiOperations;
use SushiDev\Fairu\FairuClient;

$client = new class('https://example.test', null) extends FairuClient {
    public function query(string $query, array $variables = [], ...$options): array
    {
        return ['fairuFile' => $variables];
    }
};
$api = new ApiOperations($client);
for ($i = -500; $i < 100000; $i++) {
    if ($i === 0) {
        $start = hrtime(true);
    }
    if ($api->execute('fairuFile', ['id' => $i])['id'] !== $i) {
        throw new RuntimeException('Mock failed');
    }
}
printf("fairuFile with mocked query method: %.2f ns/request over %d samples\n", (hrtime(true) - $start) / $i, $i);
