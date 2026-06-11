<?php

declare(strict_types=1);

namespace App\Services;

class DataFlowService
{
    /**
     * @param array<string,mixed> $request
     * @return array<string,mixed>
     */
    public function propagate(array $request = ['q' => 'default']): array
    {
        $tainted = $request['q'] ?? '';
        $file = $request['file'] ?? '';
        $copy = $tainted;
        $trimmed = trim((string)$copy);
        $lower = strtolower($trimmed);
        $upper = strtoupper($lower);
        $replaced = str_replace('admin', 'user', $upper);
        $sliced = substr($replaced, 0, 50);
        $json = json_encode(['q' => $sliced, 'file' => $file]);
        $decoded = json_decode((string)$json, true);
        $queryString = http_build_query($decoded ?? []);
        $joined = implode(',', array_values($decoded ?? []));
        $merged = array_merge(['joined' => $joined], $decoded ?? [], ['query' => $queryString]);
        $keys = array_keys($merged);
        array_push($keys, 'extra');
        sort($keys);

        $mapped = array_map(static fn(mixed $value): string => (string)$value, $merged);
        $filtered = array_filter($mapped, static fn(string $value): bool => $value != '');
        $reduced = array_reduce($filtered, static fn(string $carry, string $value): string => $carry . '|' . $value, '');
        $unslashed = stripslashes($reduced);

        $box = new \stdClass();
        $box->payload = $unslashed;
        $propertyName = 'payload';
        $readBack = $box->{$propertyName};

        $captured = 'prefix';
        $closure = function (string $suffix) use ($captured, $readBack): string {
            return $captured . ':' . $readBack . ':' . $suffix;
        };

        return [
            'joined' => $joined,
            'query' => $queryString,
            'reduced' => $reduced,
            'closure' => $closure('tail'),
            'keys' => $keys,
            'contains_admin' => in_array('admin', $keys),
        ];
    }

    /** @return \Generator<int,string> */
    public function streamLines(array $items): \Generator
    {
        foreach ($items as $index => $item) {
            yield $index => (string)$item;
        }

        yield from ['done'];
    }

    public function returnsTainted(mixed $value): mixed
    {
        $local = $value;
        return $local;
    }
}
