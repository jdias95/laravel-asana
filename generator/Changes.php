<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

/**
 * What generating again would change for people who use the package.
 *
 * Operations are matched by verb and path, which Asana does not change, so a new method name shows up as a rename.
 *
 * @phpstan-import-type Operation from Endpoints
 */
final readonly class Changes
{
    /** @var Collection<string, Operation> */
    private Collection $oldOperations;

    /** @var Collection<string, Operation> */
    private Collection $newOperations;

    /**
     * @param  Collection<int, Operation>  $oldOperations
     * @param  Collection<int, Operation>  $newOperations
     * @param  Collection<string, array<string, mixed>>  $oldSamples
     * @param  Collection<string, array<string, mixed>>  $newSamples
     */
    public function __construct(
        Collection $oldOperations,
        Collection $newOperations,
        private Collection $oldSamples,
        private Collection $newSamples,
    ) {
        $byRequest = fn (array $operation): string => "{$operation['verb']} {$operation['path']}";

        $this->oldOperations = $oldOperations->keyBy($byRequest);
        $this->newOperations = $newOperations->keyBy($byRequest);
    }

    /** @return Collection<int, string> */
    public function added(): Collection
    {
        return $this->missing($this->newOperations, $this->oldOperations, $this->newSamples, $this->oldSamples);
    }

    /** @return Collection<int, string> */
    public function removed(): Collection
    {
        return $this->missing($this->oldOperations, $this->newOperations, $this->oldSamples, $this->newSamples);
    }

    /** @return Collection<string, non-falsy-string> operation ID => description */
    public function renamed(): Collection
    {
        return $this->kept()
            ->filter(fn (array $operation, string $key): bool => $this->name($operation) !== $this->name($this->oldOperations[$key]))
            ->mapWithKeys(fn (array $operation, string $key): array => [
                $operation['operation'] => "{$this->name($this->oldOperations[$key])} is now {$this->name($operation)}",
            ]);
    }

    /**
     * Methods that return or require something else, and properties of another type.
     *
     * @return Collection<int, string>
     */
    public function retyped(): Collection
    {
        $contract = ['returns', 'list', 'arguments'];

        $methods = $this->kept()
            ->filter(fn (array $operation, string $key): bool => Arr::only($operation, $contract) !== Arr::only($this->oldOperations[$key], $contract))
            ->map(fn (array $operation): string => $this->name($operation));

        $properties = $this->newSamples->intersectByKeys($this->oldSamples)->flatMap(fn (array $sample, string $class): array => Collection::make($sample)
            ->filter(fn (mixed $value, string $property): bool => Arr::get($this->oldSamples[$class], $property, $value) !== $value)
            ->map(fn (mixed $value, string $property): string => "{$class}::\${$property}")
            ->values()
            ->all());

        return $methods->values()->concat($properties);
    }

    public function isBreaking(): bool
    {
        return $this->removed()->isNotEmpty() || $this->renamed()->isNotEmpty() || $this->retyped()->isNotEmpty();
    }

    public function toMarkdown(): string
    {
        $sections = Collection::make([
            'Added' => $this->added(),
            'Renamed' => $this->renamed(),
            'Changed type' => $this->retyped(),
            'Removed' => $this->removed(),
        ])
            ->filter(fn (Collection $changes): bool => $changes->isNotEmpty())
            ->map(fn (Collection $changes, string $title): string => "### {$title}\n\n{$changes->map(fn (string $change): string => "- `{$change}`")->join("\n")}\n");

        return match (true) {
            $sections->isEmpty() => "Nothing changed.\n",
            $this->isBreaking() => $sections->prepend("**This update is breaking.**\n")->join("\n"),
            default => $sections->join("\n"),
        };
    }

    /**
     * Operations that exist both before and after, as they are now.
     *
     * @return Collection<string, Operation>
     */
    private function kept(): Collection
    {
        return $this->newOperations->intersectByKeys($this->oldOperations);
    }

    /**
     * Methods, classes and properties that the first set has and the second lacks.
     *
     * @param  Collection<string, Operation>  $operations
     * @param  Collection<string, Operation>  $otherOperations
     * @param  Collection<string, array<string, mixed>>  $samples
     * @param  Collection<string, array<string, mixed>>  $otherSamples
     * @return Collection<int, string>
     */
    private function missing(Collection $operations, Collection $otherOperations, Collection $samples, Collection $otherSamples): Collection
    {
        return $operations->diffKeys($otherOperations)
            ->map(fn (array $operation): string => $this->name($operation))
            ->values()
            ->concat($samples->flatMap(fn (array $sample, string $class): array => $otherSamples->has($class)
                ? Collection::make($sample)
                    ->diffKeys($otherSamples[$class])
                    ->map(fn (mixed $value, string $property): string => "{$class}::\${$property}")
                    ->values()
                    ->all()
                : [$class])->all());
    }

    /** @param  Operation  $operation */
    private function name(array $operation): string
    {
        return "{$operation['endpoint']}()->{$operation['method']}()";
    }
}
