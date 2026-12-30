<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Endpoint;
use RuntimeException;

/**
 * Writes the classes in src/Endpoints: one per tag, with one method per operation.
 *
 * @phpstan-type Operation array{operation: string, verb: string, path: string, endpoint: string, method: string, arguments: array<int, mixed>, url: string, returns: string, list: bool}
 */
final class Endpoints
{
    private readonly MethodWriter $writer;

    /** @var Collection<int, Operation> */
    private Collection $operations;

    /** @var Collection<string, string> */
    private Collection $accessors;

    /** @param  array<int, string>  $known  IDs of the operations that are already released */
    public function __construct(
        private readonly Spec $spec,
        private readonly Naming $naming,
        Shapes $shapes,
        DataClasses $classes,
        private readonly OverrideRules $overrides,
        private readonly array $known,
    ) {
        $this->writer = new MethodWriter($spec, $shapes, $classes, $overrides);
        $this->operations = Collection::make();
        $this->accessors = Collection::make();
    }

    /** @return Collection<string, string> path => PHP */
    public function build(): Collection
    {
        $endpoints = $this->spec->operations()
            ->filter(fn (array $operation): bool => $this->isIncluded($operation))
            ->groupBy(fn (array $operation): string => $this->naming->endpoint($this->tag($operation)));

        return $endpoints
            ->union(Collection::make($this->overrides->traits)->map(fn (): Collection => Collection::make()))
            ->sortKeys()
            ->mapWithKeys(fn (Collection $operations, string $class): array => ["src/Endpoints/{$class}.php" => $this->write($class, $operations)]);
    }

    /**
     * What each method sends and returns. Call build() first.
     *
     * @return Collection<int, Operation>
     */
    public function operations(): Collection
    {
        return $this->operations;
    }

    /**
     * The facade method for each endpoint. Call build() first.
     *
     * @return Collection<string, string> class => method
     */
    public function accessors(): Collection
    {
        return $this->accessors;
    }

    /** @param  array<string, mixed>  $operation */
    private function isIncluded(array $operation): bool
    {
        $id = Arr::string($operation, 'operationId');

        return ! Str::startsWith($this->tag($operation), $this->overrides->excludedTags)
            && ! Collection::make($this->overrides->handwritten)->contains($id)
            && (! Arr::boolean($operation, 'deprecated', false) || Collection::make($this->known)->contains($id));
    }

    /** @param  array<string, mixed>  $operation */
    private function tag(array $operation): string
    {
        return Arr::string($operation, 'tags.0');
    }

    /** @param  Collection<int, array<string, mixed>>  $operations */
    private function write(string $class, Collection $operations): string
    {
        $this->accessors->put($class, $operations->isEmpty() ? Str::camel($class) : $this->naming->accessor($this->tag($operations->firstOrFail())));

        $methods = $operations->reduce(function (Collection $methods, array $operation) use ($class): Collection {
            $name = $this->naming->method($this->tag($operation), $operation);

            if ($methods->has($name)) {
                throw new RuntimeException("{$class}::{$name}() would be written twice. Name {$operation['operationId']} under \"methods\" in overrides.php.");
            }

            $method = $this->writer->write($name, $operation);
            $this->operations->push($this->describe($class, $name, $method, $operation));

            return $methods->put($name, $method);
        }, Collection::make());

        $trait = $this->overrides->traits[$class] ?? null;
        $imports = Collection::make([Endpoint::class, $trait])
            ->concat($methods->flatMap(fn (EndpointMethod $method): array => $method->imports))
            ->whereNotNull()
            ->unique()
            ->sort()
            ->map(fn (string $import): string => "use {$import};")
            ->join("\n");
        $body = $methods->pluck('code')
            ->prepend($trait === null ? null : '    use '.Str::afterLast($trait, '\\').";\n")
            ->whereNotNull()
            ->join("\n");

        return DataClasses::HEADER.<<<PHP
            namespace JDias95\LaravelAsana\Endpoints;

            {$imports}

            final class {$class} extends Endpoint
            {
            {$body}}

            PHP;
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return Operation
     */
    private function describe(string $class, string $name, EndpointMethod $method, array $operation): array
    {
        $path = Arr::string($operation, 'path');

        return [
            'operation' => Arr::string($operation, 'operationId'),
            'verb' => Arr::string($operation, 'verb'),
            'path' => $path,
            'endpoint' => $this->accessors->get($class, ''),
            'method' => $name,
            'arguments' => $method->arguments,
            'url' => Str::of($path)->replaceMatches('/\{\w+}/', '1')->value(),
            'returns' => $method->returns,
            'list' => $method->list,
        ];
    }
}
