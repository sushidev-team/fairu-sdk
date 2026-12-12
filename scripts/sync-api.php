<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

use GraphQL\Language\Parser;
use GraphQL\Type\Definition\EnumType;
use GraphQL\Type\Definition\InterfaceType;
use GraphQL\Type\Definition\ListOfType;
use GraphQL\Type\Definition\NonNull;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\ScalarType;
use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\UnionType;
use GraphQL\Utils\BuildSchema;

$projectRoot = dirname(__DIR__);
$root = $argv[3] ?? $projectRoot;
$source = file_get_contents($argv[1] ?? $projectRoot.'/tests/fixtures/schema.graphql');
$schema = BuildSchema::build($source);
$schema->assertValid();
if ($source !== file_get_contents($projectRoot.'/tests/fixtures/schema.graphql') && ! isset($argv[2])) {
    throw new RuntimeException('A replacement schema requires a source metadata JSON as the second argument.');
}
$provenance = json_decode(file_get_contents($argv[2] ?? $projectRoot.'/tests/fixtures/schema-source.json'), true, flags: JSON_THROW_ON_ERROR);
$validSource = isset($provenance['source_url'])
    ? $provenance['source_url'] === 'https://api.fairu.app/schema.graphql'
        && hash('sha256', $source) === ($provenance['source_sha256'] ?? null)
    : ! empty($provenance['source_repository']) && preg_match('/^[a-f0-9]{40}$/i', $provenance['source_commit'] ?? '');
if (! $validSource) {
    throw new RuntimeException('Provide a repository and commit or a verified Fairu SDL digest.');
}
$overrides = json_decode(file_get_contents($projectRoot.'/tests/fixtures/selection-overrides.json'), true, flags: JSON_THROW_ON_ERROR);
$collisions = array_intersect(array_keys($schema->getQueryType()->getFields()), array_keys($schema->getMutationType()?->getFields() ?? []));
$selection = function (Type $type, int $depth = 0) use (&$selection): string {
    $type = Type::getNamedType($type);
    if ($type instanceof UnionType) {
        return '{ __typename }';
    }
    if (! $type instanceof ObjectType && ! $type instanceof InterfaceType) {
        return '';
    }
    $preferred = explode(' ', 'id file_id signature mime size name title status url success message count total currentPage lastPage perPage hasMorePages channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at episode_id kind artwork_url offset_seconds');
    $hasRequired = fn ($field): bool => count(array_filter($field->args, fn ($arg) => $arg->getType() instanceof NonNull && ! $arg->defaultValueExists())) > 0;
    $fields = ['__typename'];
    foreach ($preferred as $name) {
        if (! $type->hasField($name)) {
            continue;
        }
        $field = $type->getField($name);
        $named = Type::getNamedType($field->getType());
        if (! $hasRequired($field) && ! $named instanceof ObjectType && ! $named instanceof InterfaceType && ! $named instanceof UnionType) {
            $fields[] = $name;
        }
    }
    if ($depth < 2) {
        foreach (['data', 'items', 'radio', 'paginatorInfo'] as $name) {
            if ($type->hasField($name) && ! $hasRequired($type->getField($name))) {
                $fields[] = $name.' '.$selection($type->getField($name)->getType(), $depth + 1);
            }
        }
    }

    return '{ '.implode(' ', $fields ?: ['__typename']).' }';
};
$scalar = function (ScalarType $type, string $name): mixed {
    return match (true) {
        $type->name === 'Boolean' => in_array($name, ['success', 'deleteFairuSubTenant'], true),
        in_array($name, ['server_time_ms', 'stream_origin_ms'], true) => $type->name === 'String' ? '1795867200000' : 1795867200000,
        in_array($name, ['current_index', 'position_seconds', 'elapsed_seconds', 'offset_seconds'], true) => 0,
        $name === 'duration_seconds' => 120,
        in_array($type->name, ['Int', 'Float'], true) => 1,
        $type->name === 'ID' => '00000000-0000-4000-8000-000000000001',
        $type->name === 'Date' => '2026-11-28',
        $type->name === 'DateTime' => '2026-11-28 12:00:00',
        (bool) preg_match('/JSON|Mixed|WorkflowStructure/', $type->name) => new stdClass,
        $name === 'src' => 'https://example.test/media/fixture.mp3',
        in_array($name, ['preRoll', 'vmap', 'tagUrl'], true) => 'https://example.test/ads/fixture.xml',
        $name === 'position' => 'pre',
        $name === 'token' => str_repeat('a', 64),
        str_ends_with($name, 'url') => 'https://example.test/'.$name,
        default => 'Fixture '.$name,
    };
};
$input = function (Type $type, string $name, int $depth = 0) use (&$input, $scalar): mixed {
    if ($type instanceof NonNull) {
        return $input($type->getWrappedType(), $name, $depth);
    }
    if ($type instanceof ListOfType) {
        return [];
    }
    if ($type instanceof EnumType) {
        return $type->getValues()[0]->value;
    }
    if ($type instanceof ScalarType) {
        return $scalar($type, $name);
    }
    if ($depth > 8) {
        return null;
    }
    $result = [];
    foreach ($type->getFields() as $field) {
        if ($field->getType() instanceof NonNull && ! $field->defaultValueExists()) {
            $result[$field->name] = $input($field->getType(), $field->name, $depth + 1);
        }
    }

    return $result ?: new stdClass;
};
$output = function (Type $type, $selected, string $name) use (&$output, $scalar, $schema): mixed {
    if ($type instanceof NonNull) {
        return $output($type->getWrappedType(), $selected, $name);
    }
    if ($type instanceof ListOfType) {
        return [$output($type->getWrappedType(), $selected, $name)];
    }
    if ($type instanceof EnumType) {
        return $type->getValues()[0]->name;
    }
    if ($type instanceof ScalarType) {
        return $scalar($type, $name);
    }
    if ($type instanceof UnionType) {
        $concrete = $schema->getPossibleTypes($type)[0];
        foreach ($selected->selections as $node) {
            if ($node instanceof GraphQL\Language\AST\InlineFragmentNode && $node->typeCondition->name->value === $concrete->name) {
                return ['__typename' => $concrete->name] + $output($concrete, $node->selectionSet, $name);
            }
        }

        return ['__typename' => $concrete->name];
    }
    $result = [];
    foreach ($selected?->selections ?? [] as $field) {
        $result[$field->name->value] = $field->name->value === '__typename' ? ($type instanceof InterfaceType ? $schema->getPossibleTypes($type)[0]->name : $type->name) : $output($type->getField($field->name->value)->getType(), $field->selectionSet, $field->name->value);
    }

    if ($type->name === 'FairuVideoChannelRadio') {
        if (array_key_exists('status', $result)) {
            $result['status'] = 'playing';
        }
        if (array_key_exists('program_update', $result)) {
            $result['program_update'] = null;
        }
    }
    if ($type->name === 'FairuRadioTrack' && array_key_exists('kind', $result)) {
        $result['kind'] = 'music';
    }

    return $result ?: new stdClass;
};
$catalog = $fixtures = [];
foreach (['query' => $schema->getQueryType(), 'mutation' => $schema->getMutationType()] as $kind => $type) {
    foreach ($type->getFields() as $name => $field) {
        $args = $variables = $required = [];
        foreach ($field->args as $arg) {
            $args[$arg->name] = (string) $arg->getType();
            if ($arg->getType() instanceof NonNull && ! $arg->defaultValueExists()) {
                $required[] = $arg->name;
            }
            $variables[$arg->name] = $arg->defaultValueExists() ? $arg->defaultValue : $input($arg->getType(), $arg->name);
        }
        $select = $overrides[$name] ?? $selection($field->getType());
        $key = in_array($name, $collisions, true) ? $kind.'.'.$name : $name;
        $operationName = 'Api'.(in_array($name, $collisions, true) ? ucfirst($kind) : '').ucfirst($name);
        $catalog[$key] = ['kind' => $kind, 'field' => $name, 'operationName' => $operationName, 'args' => $args, 'required' => $required, 'selection' => $select];
        $selected = $select === '' ? null : Parser::parse('query { sample '.$select.' }')->definitions[0]->selectionSet->selections[0]->selectionSet;
        $fixtures[$key] = ['variables' => $variables ?: new stdClass, 'data' => ['__typename' => $type->name, $name => $output($field->getType(), $selected, $name)]];
    }
}
$provenance['operations'] = count($catalog);
$provenance['queries'] = count($schema->getQueryType()->getFields());
$provenance['mutations'] = count($schema->getMutationType()?->getFields() ?? []);
$manifest = array_map(fn ($entry) => ['args' => (object) $entry['args']] + $entry, $catalog);
$artifacts = [
    'operations.json' => json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n",
    'tests/fixtures/schema.graphql' => $source,
    'tests/fixtures/schema-source.json' => json_encode($provenance, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n",
    'tests/fixtures/api.json' => json_encode($fixtures, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n",
    'src/Api/OperationCatalog.php' => "<?php\n\ndeclare(strict_types=1);\n\nnamespace SushiDev\\Fairu\\Api;\n\n/** Generated from tests/fixtures/schema.graphql by composer schema:sync. */\nfinal class OperationCatalog\n{\n    public const OPERATIONS = ".preg_replace('/[ \t]+$/m', '', var_export($catalog, true)).";\n}\n",
];
$staged = $previous = $applied = [];
try {
    foreach ($artifacts as $relative => $contents) {
        $target = $root.'/'.$relative;
        if (! is_dir(dirname($target)) && ! @mkdir(dirname($target), 0777, true)) {
            throw new RuntimeException('Cannot prepare '.dirname($target));
        }
        $temporary = @tempnam(dirname($target), '.fairu-sync-');
        if ($temporary === false) {
            throw new RuntimeException('Cannot stage '.$target);
        }
        $staged[$target] = $temporary;
        if (is_file($target) && ! is_writable($target)) {
            throw new RuntimeException('Cannot write '.$target);
        }
        $previous[$target] = is_file($target) ? file_get_contents($target) : null;
        if (file_put_contents($temporary, $contents) !== strlen($contents)) {
            throw new RuntimeException('Cannot write '.$target);
        }
        chmod($temporary, 0644);
    }
    foreach ($staged as $target => $temporary) {
        if (! @rename($temporary, $target)) {
            throw new RuntimeException('Cannot replace '.$target);
        }
        $applied[] = $target;
    }
} catch (Throwable $exception) {
    foreach (array_reverse($applied) as $target) {
        if ($previous[$target] === null) {
            @unlink($target);
        } else {
            file_put_contents($target, $previous[$target]);
        }
    }
    throw $exception;
} finally {
    foreach ($staged as $temporary) {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
}
fwrite(STDOUT, 'Generated '.count($catalog)." schema operations and test fixtures.\n");
