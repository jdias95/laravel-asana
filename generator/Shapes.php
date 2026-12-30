<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** Describes request values as PHPStan types, so editors can complete them and Larastan can check them. */
final readonly class Shapes
{
    private const int MAX_DEPTH = 3;

    private const int MAX_KEYS_ON_ONE_LINE = 3;

    public function __construct(private Spec $spec) {}

    /** @param  array<string, mixed>  $schema */
    public function of(array $schema): string
    {
        return $this->describe($schema, 0);
    }

    /** @param  array<string, mixed>  $schema */
    private function describe(array $schema, int $depth): string
    {
        $schema = $this->spec->flatten($schema);
        $type = $this->type($schema, $depth);

        return Arr::boolean($schema, 'nullable', false) && $type !== 'mixed' ? "{$type}|null" : $type;
    }

    /** @param  array<string, mixed>  $schema */
    private function type(array $schema, int $depth): string
    {
        $writable = Collection::make(Arr::array($schema, 'properties', []))
            ->reject(fn (array $property): bool => Arr::boolean($this->spec->flatten($property), 'readOnly', false));
        $variants = Collection::make(Arr::array($schema, 'oneOf', Arr::array($schema, 'anyOf', [])));
        $values = Collection::make(Arr::array($schema, 'enum', []))->whereNotNull();

        return match (true) {
            $writable->isNotEmpty() && $depth <= self::MAX_DEPTH => $this->object($writable, Arr::array($schema, 'required', []), $depth),
            $variants->isNotEmpty() => $variants->map(fn (array $variant): string => $this->describe($variant, $depth + 1))->join('|'),
            $values->isNotEmpty() => $values->map(fn (mixed $value): string => var_export($value, true))->join('|'),
            default => match (Arr::get($schema, 'type')) {
                'string' => Arr::get($schema, 'format') === 'date-time' ? '\DateTimeInterface|string' : 'string',
                'integer' => 'int',
                'number' => 'int|float',
                'boolean' => 'bool',
                'array' => 'list<'.$this->describe(Arr::array($schema, 'items', []), $depth + 1).'>',
                'object' => 'array<array-key, mixed>',
                default => $writable->isEmpty() ? 'mixed' : 'array<array-key, mixed>',
            },
        };
    }

    /**
     * @param  Collection<string, array<string, mixed>>  $properties
     * @param  array<int, string>  $required
     */
    private function object(Collection $properties, array $required, int $depth): string
    {
        $keys = $properties->map(function (array $property, string $name) use ($required, $depth): string {
            $key = Str::isMatch('/^[a-z_]\w*$/i', $name) ? $name : "'{$name}'";
            $optional = Collection::make($required)->contains($name) ? '' : '?';

            return "{$key}{$optional}: {$this->describe($property, $depth + 1)}";
        });

        return $keys->count() > self::MAX_KEYS_ON_ONE_LINE
            ? "array{\n    ".Str::replace("\n", "\n    ", $keys->join(",\n")).",\n}"
            : "array{{$keys->join(', ')}}";
    }
}
