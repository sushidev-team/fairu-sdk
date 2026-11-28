<?php

declare(strict_types=1);

use GraphQL\GraphQL;
use GraphQL\Language\Parser;
use GraphQL\Type\Schema;
use GraphQL\Utils\BuildSchema;
use GraphQL\Validator\DocumentValidator;
use GraphQL\Validator\Rules\NoUnusedFragments;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use SushiDev\Fairu\Api\ApiOperations;
use SushiDev\Fairu\Api\OperationCatalog;
use SushiDev\Fairu\Exceptions\FairuException;
use SushiDev\Fairu\FairuClient;

function sdkApiSchema(): Schema
{
    static $schema;

    return $schema ??= BuildSchema::build(file_get_contents(__DIR__.'/../fixtures/schema.graphql'), null, ['assumeValidSDL' => true]);
}

dataset('all current Fairu API operations', array_map(fn (string $name): array => [$name], array_keys(OperationCatalog::OPERATIONS)));

it('validates every operation against the current schema and sends its mock payload without losing values', function (string $name) {
    $fixtureObject = json_decode(file_get_contents(__DIR__.'/../fixtures/api.json'), flags: JSON_THROW_ON_ERROR)->$name;
    $fixture = ['variables' => get_object_vars($fixtureObject->variables), 'data' => json_decode(json_encode($fixtureObject->data), true)];
    $history = [];
    $stack = HandlerStack::create(new MockHandler([new Response(200, ['Content-Type' => 'application/json'], json_encode(['data' => $fixture['data']], JSON_THROW_ON_ERROR))]));
    $stack->push(Middleware::history($history));
    $client = new FairuClient('https://example.test', null);
    $property = new ReflectionProperty($client, 'httpClient');
    $property->setValue($client, new Client([...$property->getValue($client)->getConfig(), 'handler' => $stack]));

    expect($client->api()->execute($name, $fixture['variables']))->toEqual($fixture['data'][$name])
        ->and($client->api())->toBe($client->api());
    $request = $history[0]['request'];
    $payload = json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR);
    expect(json_decode((string) $request->getBody())->variables)->toEqual($fixtureObject->variables);
    expect($payload['variables'])->toEqual(json_decode(json_encode($fixtureObject->variables), true))
        ->and((string) $request->getUri())->toBe('https://example.test/graphql')
        ->and($request->hasHeader('Authorization'))->toBeFalse()
        ->and(DocumentValidator::validate(sdkApiSchema(), Parser::parse($payload['query'])))->toBe([]);
})->with('all current Fairu API operations');

it('covers exactly the current query and mutation fields and refuses unknown or incomplete operations', function () {
    $schema = sdkApiSchema();
    $fields = [...array_keys($schema->getQueryType()->getFields()), ...array_keys($schema->getMutationType()->getFields())];
    expect(array_keys(OperationCatalog::OPERATIONS))->toEqual($fields);
    expect(fn () => ApiOperations::document('unknown', []))->toThrow(InvalidArgumentException::class);
    expect(fn () => ApiOperations::document('fairuFile', []))->toThrow(InvalidArgumentException::class);
    expect(fn () => ApiOperations::document('fairuFile', ['id', 'unsafe']))->toThrow(InvalidArgumentException::class);
});

it('keeps radio playback and revision-based control documents compatible with the schema', function () {
    $documents = [
        ApiOperations::document('fairuPublicVideoChannelRadio', ['token'], ApiOperations::radioSelection()),
        ApiOperations::document('fairuPublicRadioStation', ['id'], '{ id radio '.ApiOperations::radioSelection().' }'),
        ApiOperations::document('controlFairuVideoChannelRadio', ['id', 'command', 'revision', 'position_seconds'], ApiOperations::radioSelection()),
    ];
    foreach ($documents as $document) {
        expect(DocumentValidator::validate(sdkApiSchema(), Parser::parse($document)))->toBe([]);
    }
});

it('keeps every predefined fragment compatible with the current schema', function (string $class, string $variant) {
    $rules = DocumentValidator::allRules();
    unset($rules[NoUnusedFragments::class]);
    expect(DocumentValidator::validate(sdkApiSchema(), Parser::parse($class::$variant()->toFragmentDefinition()), $rules))->toBe([]);
})->with((function (): array {
    $cases = [];
    foreach (glob(__DIR__.'/../../src/Fragments/Predefined/*.php') as $file) {
        $class = 'SushiDev\\Fairu\\Fragments\\Predefined\\'.basename($file, '.php');
        foreach (['minimal', 'default', 'full'] as $variant) {
            $cases[basename($file).':'.$variant] = [$class, $variant];
        }
    }

    return $cases;
})());

it('uses authenticated radio helpers without losing nulls, false or control revisions', function () {
    $history = [];
    $responses = array_map(fn () => new Response(200, [], '{"data":{}}'), range(1, 4));
    $stack = HandlerStack::create(new MockHandler($responses));
    $stack->push(Middleware::history($history));
    $client = new FairuClient('https://example.test', 'test-only-token');
    $property = new ReflectionProperty($client, 'httpClient');
    $property->setValue($client, new Client([...$property->getValue($client)->getConfig(), 'handler' => $stack]));
    $id = '00000000-0000-4000-8000-000000000001';
    $client->api()->publicRadio(str_repeat('a', 64));
    $client->api()->publicStation($id);
    $client->api()->controlRadio($id, 'PAUSE', 7, 0.0);
    $client->api()->execute('updateFairuVideoChannelEpisode', ['channel' => $id, 'id' => $id, 'input' => ['title' => 'Fixture', 'ad_clips' => null, 'ads_enabled' => false]]);
    foreach ($history as $call) {
        expect($call['request']->getHeaderLine('Authorization'))->toBe('Bearer test-only-token');
        $body = json_decode((string) $call['request']->getBody(), true);
        expect(DocumentValidator::validate(sdkApiSchema(), Parser::parse($body['query'])))->toBe([]);
    }
    $control = json_decode((string) $history[2]['request']->getBody(), true)['variables'];
    $episode = json_decode((string) $history[3]['request']->getBody(), true)['variables'];
    expect($control)->toMatchArray(['id' => $id, 'command' => 'PAUSE', 'revision' => 7, 'position_seconds' => 0])
        ->and($episode['input'])->toMatchArray(['ad_clips' => null, 'ads_enabled' => false]);
});

it('retries transient reads but never replays mutations or forbidden requests', function (string $type, int $status, int $expected) {
    $history = [];
    $stack = HandlerStack::create(new MockHandler([new Response($status), new Response(200, [], '{"data":{"result":true}}')]));
    $stack->push(Middleware::history($history));
    $client = new FairuClient('https://example.test', 'test-only', retryConfig: ['times' => 3, 'sleep' => 0]);
    $property = new ReflectionProperty($client, 'httpClient');
    $property->setValue($client, new Client([...$property->getValue($client)->getConfig(), 'handler' => $stack]));
    if ($expected === 2) {
        expect($client->query('query { result }'))->toBe(['result' => true]);
    } else {
        expect(fn () => $client->$type($type.' { result }'))->toThrow(FairuException::class);
    }
    expect($history)->toHaveCount($expected);
})->with([['query', 502, 2], ['query', 403, 1], ['mutate', 502, 1], ['mutate', 403, 1]]);

it('validates every existing query and mutation template against the current schema', function (string $document) {
    expect(DocumentValidator::validate(sdkApiSchema(), Parser::parse($document)))->toBe([]);
})->with((function (): array {
    $cases = [];
    foreach (['Queries', 'Mutations'] as $directory) {
        foreach (glob(__DIR__.'/../../src/'.$directory.'/*.php') as $file) {
            preg_match_all("/<<<(?:'GRAPHQL'|GRAPHQL)\\n(.*?)^\\s*GRAPHQL;/ms", file_get_contents($file), $matches);
            foreach ($matches[1] as $index => $document) {
                $document = str_replace('\\$', '$', $document);
                $document = preg_replace('/\{\$\w+\}/', '{ __typename }', $document);
                $cases[basename($file).':'.$index] = [$document];
            }
        }
    }

    return $cases;
})());

it('preserves one-time provisioning secrets and returns the public episode advertising plan', function () {
    $fixtures = json_decode(file_get_contents(__DIR__.'/../fixtures/api.json'), true);
    expect($fixtures['createFairuTenant']['data']['createFairuTenant']['api_key'])->not->toBeEmpty()
        ->and($fixtures['createFairuSubTenant']['data']['createFairuSubTenant']['api_key'])->not->toBeEmpty()
        ->and($fixtures['createFairuRakuCredential']['data']['createFairuRakuCredential']['secret_access_key'])->not->toBeEmpty()
        ->and($fixtures['fairuPublicVideoChannel']['data']['fairuPublicVideoChannel']['episodes'][0]['advertising']['clips'][0]['src'])->not->toBeEmpty();
});

it('retries incomplete read transfers without retrying a mutation', function (?int $status, string $operation, int $expected) {
    $history = [];
    $transfer = new RequestException('Synthetic incomplete transfer', new Request('POST', 'https://example.test/graphql'), $status === null ? null : new Response($status), null, ['errno' => 18]);
    $stack = HandlerStack::create(new MockHandler([$transfer, new Response(200, [], '{"data":{"result":true}}')]));
    $stack->push(Middleware::history($history));
    $client = new FairuClient('https://example.test', null, retryConfig: ['times' => 3, 'sleep' => 0]);
    $property = new ReflectionProperty($client, 'httpClient');
    $property->setValue($client, new Client([...$property->getValue($client)->getConfig(), 'handler' => $stack]));
    if ($expected === 2) {
        expect($client->$operation('query { result }'))->toBe(['result' => true]);
    } else {
        expect(fn () => $client->$operation('mutation { result }'))->toThrow(FairuException::class);
    }
    expect($history)->toHaveCount($expected);
})->with([[null, 'query', 2], [200, 'query', 2], [403, 'query', 1], [null, 'mutate', 1], [200, 'mutate', 1]]);

it('can read basic metadata of an asset larger than the GraphQL integer size field', function () {
    $id = '00000000-0000-4000-8000-000000000001';
    $result = GraphQL::executeQuery(sdkApiSchema(), ApiOperations::document('fairuFile', ['id']), ['fairuFile' => ['id' => $id, 'name' => 'large.mp4', 'mime' => 'video/mp4', 'url' => 'https://example.test/large.mp4', 'size' => 3221225472]], variableValues: ['id' => $id])->toArray();
    expect($result)->not->toHaveKey('errors')
        ->and($result['data']['fairuFile'])->toMatchArray(['id' => $id, 'name' => 'large.mp4']);
});
