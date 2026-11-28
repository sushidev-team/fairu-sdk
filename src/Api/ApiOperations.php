<?php

declare(strict_types=1);

namespace SushiDev\Fairu\Api;

use InvalidArgumentException;
use SushiDev\Fairu\FairuClient;

/** Schema-backed access to every Fairu query and mutation. Values remain GraphQL variables. */
final class ApiOperations
{
    public function __construct(private readonly FairuClient $client) {}

    public function execute(string $name, array $variables = [], ?string $selection = null): mixed
    {
        $operation = OperationCatalog::OPERATIONS[$name] ?? throw new InvalidArgumentException('Unknown Fairu operation: '.$name);
        $document = self::document($name, array_keys($variables), $selection);
        $response = $operation['kind'] === 'query'
            ? $this->client->query($document, $variables)
            : $this->client->mutate($document, $variables);

        return $response[$operation['field']] ?? null;
    }

    public static function document(string $name, array $arguments, ?string $selection = null): string
    {
        $operation = OperationCatalog::OPERATIONS[$name] ?? throw new InvalidArgumentException('Unknown Fairu operation: '.$name);
        foreach ($arguments as $argument) {
            if (! array_key_exists($argument, $operation['args'])) {
                throw new InvalidArgumentException('Unknown argument '.$argument.' for '.$name);
            }
        }
        foreach ($operation['required'] as $required) {
            if (! in_array($required, $arguments, true)) {
                throw new InvalidArgumentException('Missing argument '.$required.' for '.$name);
            }
        }
        $definitions = [];
        $bindings = [];
        foreach ($arguments as $argument) {
            $definitions[] = '$'.$argument.': '.$operation['args'][$argument];
            $bindings[] = $argument.': $'.$argument;
        }
        $definitions = $definitions === [] ? '' : '('.implode(', ', $definitions).')';
        $bindings = $bindings === [] ? '' : '('.implode(', ', $bindings).')';
        $selection = $selection ?? $operation['selection'];

        return $operation['kind'].' '.$operation['operationName'].$definitions.' { __typename '.$operation['field'].$bindings.' '.$selection.' }';
    }

    public function publicRadio(string $token): ?array
    {
        return $this->execute('fairuPublicVideoChannelRadio', ['token' => $token], self::radioSelection());
    }

    public function publicStation(string $channelId): ?array
    {
        return $this->execute('fairuPublicRadioStation', ['id' => $channelId], '{ id name description url website logo cover accent radio '.self::radioSelection().' }');
    }

    public function controlRadio(string $id, string $command, int $revision, ?float $position = null): ?array
    {
        $variables = ['id' => $id, 'command' => $command, 'revision' => $revision];
        if ($position !== null) {
            $variables['position_seconds'] = $position;
        }

        return $this->execute('controlFairuVideoChannelRadio', $variables, self::radioSelection());
    }

    public static function radioSelection(): string
    {
        return '{ id channel_id name status revision program_revision program_update loop shuffle server_time_ms stream_origin_ms position_seconds elapsed_seconds duration_seconds current_index current_title listener_count listener_url share_url state_url stream_url expires_at items { episode_id kind title artwork_url offset_seconds duration_seconds } }';
    }
}
