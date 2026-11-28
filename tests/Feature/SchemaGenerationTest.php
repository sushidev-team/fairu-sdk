<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

function sdkGenerationFixture(): array
{
    $directory = sys_get_temp_dir().'/fairu-php-schema-'.bin2hex(random_bytes(8));
    mkdir($directory, 0777, true);
    $schema = 'scalar DateTime interface Node { id: ID! } type Item implements Node { id: ID! } type Clock { server_time_ms: String } type Query { shared: Node clock: Clock date: DateTime } type Mutation { shared: Node deleteFairuSubTenant: Boolean! }';
    file_put_contents($directory.'/candidate.graphql', $schema);
    file_put_contents($directory.'/source.json', json_encode(['source_repository' => 'test/schema', 'source_commit' => str_repeat('0', 40)]));

    return [$directory, new Process([PHP_BINARY, __DIR__.'/../../scripts/sync-api.php', $directory.'/candidate.graphql', $directory.'/source.json', $directory.'/output'])];
}

it('preserves both duplicate roots and generates selected interface fields and valid clocks', function () {
    [$directory, $process] = sdkGenerationFixture();
    try {
        $process->mustRun();
        $fixtures = json_decode(file_get_contents($directory.'/output/tests/fixtures/api.json'), true);
        expect($fixtures['query.shared']['data']['shared'])->toBe(['__typename' => 'Item', 'id' => '00000000-0000-4000-8000-000000000001'])
            ->and($fixtures['mutation.shared']['data']['shared']['id'])->toBe('00000000-0000-4000-8000-000000000001')
            ->and($fixtures['clock']['data']['clock']['server_time_ms'])->toMatch('/^\d+$/')
            ->and($fixtures['date']['data']['date'])->toBe('2026-11-28 12:00:00')
            ->and($fixtures['deleteFairuSubTenant']['data']['deleteFairuSubTenant'])->toBeTrue();
        $metadata = json_decode(file_get_contents($directory.'/output/tests/fixtures/schema-source.json'), true);
        expect($metadata)->toMatchArray(['operations' => 5, 'queries' => 3, 'mutations' => 2]);
    } finally {
        (new Filesystem)->deleteDirectory($directory);
    }
});

it('does not replace a consistent snapshot when staging or publishing fails', function (bool $malformed) {
    [$directory, $process] = sdkGenerationFixture();
    try {
        mkdir($directory.'/output/tests/fixtures', 0777, true);
        file_put_contents($directory.'/output/tests/fixtures/schema.graphql', 'previous-schema');
        file_put_contents($directory.'/output/tests/fixtures/api.json', 'previous-fixtures');
        if ($malformed) {
            file_put_contents($directory.'/candidate.graphql', 'type Query {');
        } else {
            mkdir($directory.'/output/src/Api/OperationCatalog.php', 0777, true);
        }
        $process->run();
        expect($process->isSuccessful())->toBeFalse()
            ->and(file_get_contents($directory.'/output/tests/fixtures/schema.graphql'))->toBe('previous-schema')
            ->and(file_get_contents($directory.'/output/tests/fixtures/api.json'))->toBe('previous-fixtures');
    } finally {
        (new Filesystem)->deleteDirectory($directory);
    }
})->with([true, false]);
