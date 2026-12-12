<?php

use SushiDev\Fairu\Api\ApiOperations;
use SushiDev\Fairu\Api\OperationCatalog;
use SushiDev\Fairu\FairuClient;

it('discovers reads offline and includes writes only by request', function () {
    expect(array_unique(array_column(ApiOperations::discover(), 'kind')))->toBe(['query'])
        ->and(ApiOperations::discover('', true))->toBe(OperationCatalog::OPERATIONS)
        ->and(ApiOperations::discover('updatefairuvideochannelradio', true)['updateFairuVideoChannelRadio']['required'])->toBe(['id', 'crossfade_seconds']);
});

it('reuses documents without leaking variables or custom selections', function () {
    $mock = Mockery::mock(FairuClient::class);
    $mock->shouldReceive('query')->times(4)->andReturnUsing(function ($doc, $vars) {
        return ['fairuFile' => [$doc, $vars['id']]];
    });
    $api = new ApiOperations($mock);
    $first = $api->execute('fairuFile', ['id' => 'demo-a']);
    expect($api->execute('fairuFile', ['id' => 'demo-b']))->toBe([$first[0], 'demo-b'])
        ->and($api->execute('fairuFile', ['id' => 'demo-c'], '{ id }')[0])->not->toBe($first[0])
        ->and($api->execute('fairuFile', ['id' => 'demo-d'])[0])->toBe($first[0]);
});

it('handles byte counts above the GraphQL integer range', function () {
    $mock = Mockery::mock(FairuClient::class);
    $mock->shouldReceive('query')->once()->andReturn(['fairuFilesTotalSize' => 4294967296.0]);
    expect((new \SushiDev\Fairu\Queries\AssetQueries($mock))->totalSize(['demo']))->toBe(4294967296);
});
