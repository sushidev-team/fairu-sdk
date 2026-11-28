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

$root = dirname(__DIR__);
$source = file_get_contents($argv[1] ?? $root.'/tests/fixtures/schema.graphql');
$schema = BuildSchema::build($source, null, ['assumeValidSDL' => true]);
$selection = function (Type $type, int $depth = 0) use (&$selection): string {
    $type = Type::getNamedType($type);
    if ($type instanceof UnionType) {
        return '{ __typename }';
    }
    if (! $type instanceof ObjectType && ! $type instanceof InterfaceType) {
        return '';
    }
    $preferred = explode(' ', 'id name title status url success message count total currentPage lastPage perPage hasMorePages channel_id revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at episode_id kind artwork_url offset_seconds');
    $hasRequired = fn ($field): bool => count(array_filter($field->args, fn ($arg) => $arg->getType() instanceof NonNull && ! $arg->defaultValueExists())) > 0;
    $fields = [];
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
        $type->name === 'Boolean' => $name === 'success',
        in_array($type->name, ['Int', 'Float'], true) => 1,
        $type->name === 'ID' => '00000000-0000-4000-8000-000000000001',
        $type->name === 'Date' => '2026-11-28',
        $type->name === 'DateTime' => '2026-11-28T12:00:00Z',
        (bool) preg_match('/JSON|Mixed|WorkflowStructure/', $type->name) => new stdClass,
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
    if ($type instanceof UnionType || $type instanceof InterfaceType) {
        return ['__typename' => $schema->getPossibleTypes($type)[0]->name];
    }
    $result = [];
    foreach ($selected?->selections ?? [] as $field) {
        $result[$field->name->value] = $field->name->value === '__typename' ? $type->name : $output($type->getField($field->name->value)->getType(), $field->selectionSet, $field->name->value);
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
        $select = $selection($field->getType());
        $catalog[$name] = ['kind' => $kind, 'args' => $args, 'required' => $required, 'selection' => $select];
        $selected = $select === '' ? null : Parser::parse('query { sample '.$select.' }')->definitions[0]->selectionSet->selections[0]->selectionSet;
        $fixtures[$name] = ['variables' => $variables ?: new stdClass, 'data' => [$name => $output($field->getType(), $selected, $name)]];
    }
}
file_put_contents($root.'/tests/fixtures/schema.graphql', $source);
file_put_contents($root.'/tests/fixtures/api.json', json_encode($fixtures, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
file_put_contents($root.'/src/Api/OperationCatalog.php', "<?php\n\ndeclare(strict_types=1);\n\nnamespace SushiDev\\Fairu\\Api;\n\n/** Generated from tests/fixtures/schema.graphql by composer schema:sync. */\nfinal class OperationCatalog\n{\n    public const OPERATIONS = ".var_export($catalog, true).";\n}\n");
fwrite(STDOUT, 'Generated '.count($catalog)." schema operations and test fixtures.\n");
