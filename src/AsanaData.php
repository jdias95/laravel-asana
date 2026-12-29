<?php

namespace JDias95\LaravelAsana;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JsonSerializable;

/**
 * A record from Asana.
 *
 * Asana leaves out fields that were not requested, so a null property can mean
 * "empty" or "not requested". has() tells them apart.
 *
 * @implements Arrayable<string, mixed>
 *
 * @phpstan-consistent-constructor
 */
abstract readonly class AsanaData implements Arrayable, JsonSerializable
{
    /** @param  array<string, mixed>  $attributes */
    public function __construct(protected array $attributes) {}

    /** @return Collection<int, static> */
    final public static function collect(mixed $items): Collection
    {
        return Collection::make(Arr::wrap($items))
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): static => new static($item))
            ->values();
    }

    /** Whether Asana sent this field, even if it is null. Accepts a path such as "assignee.name". */
    public function has(string $path): bool
    {
        return Arr::has($this->attributes, $path);
    }

    /** The value exactly as Asana sent it, including fields this package does not know yet. */
    public function raw(string $path): mixed
    {
        return Arr::get($this->attributes, $path);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return $this->attributes;
    }

    protected function requiredString(string $key): string
    {
        return $this->string($key) ?? throw new AsanaException("Asana's reply has no [{$key}] for ".static::class.'.');
    }

    protected function string(string $key): ?string
    {
        $value = $this->raw($key);

        return is_scalar($value) ? (string) $value : null;
    }

    protected function integer(string $key): ?int
    {
        $value = $this->raw($key);

        return is_numeric($value) ? (int) $value : null;
    }

    protected function number(string $key): int|float|null
    {
        $value = $this->raw($key);

        return is_numeric($value) ? $value + 0 : null;
    }

    protected function boolean(string $key): ?bool
    {
        $value = $this->raw($key);

        return is_bool($value) ? $value : null;
    }

    protected function dateTime(string $key): ?CarbonImmutable
    {
        $value = $this->string($key);

        // Carbon reads an empty string as the current time.
        return $value === null || $value === '' ? null : CarbonImmutable::parse($value);
    }

    /**
     * @template T of AsanaData
     *
     * @param  class-string<T>  $class
     * @return T|null
     */
    protected function object(string $key, string $class): ?AsanaData
    {
        $value = $this->raw($key);

        return is_array($value) ? new $class($value) : null;
    }

    /**
     * @template T of AsanaData
     *
     * @param  class-string<T>  $class
     * @return Collection<int, T>
     */
    protected function objects(string $key, string $class): Collection
    {
        return $class::collect($this->raw($key));
    }

    /** @return Collection<int, string> */
    protected function strings(string $key): Collection
    {
        return Collection::make(Arr::wrap($this->raw($key)))
            ->filter(fn (mixed $value): bool => is_string($value))
            ->values();
    }

    /** @return array<array-key, mixed> */
    protected function items(string $key): array
    {
        return Arr::wrap($this->raw($key));
    }
}
