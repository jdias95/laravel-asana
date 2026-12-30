<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Collection;

/** Turns Asana's spec into the package's generated files. */
final readonly class Generator
{
    /** @param  array<int, string>  $known  IDs of the operations that are already released */
    public function __construct(private Spec $spec, private OverrideRules $overrides, private array $known = []) {}

    /** @return Collection<string, string> path => contents */
    public function files(): Collection
    {
        $naming = new Naming($this->overrides);
        $classes = new DataClasses($this->spec, $naming, $this->overrides);
        $endpoints = new Endpoints($this->spec, $naming, new Shapes($this->spec), $classes, $this->overrides, $this->known);

        // Endpoints come first, because they ask for the data classes they return.
        return $endpoints->build()
            ->union($classes->build())
            ->put('src/ProvidesEndpoints.php', $this->providesEndpoints($endpoints->accessors()))
            ->put('src/Facades/Asana.php', $this->facade($endpoints->accessors()))
            ->put('tests/Fixtures/operations.json', $this->json($endpoints->operations()))
            ->put('tests/Fixtures/samples.json', $this->json($classes->samples()))
            ->put('generator/spec.json', $this->json(Collection::make(['commit' => $this->spec->commit])))
            ->sortKeys();
    }

    /** @param  Collection<string, string>  $accessors */
    private function providesEndpoints(Collection $accessors): string
    {
        $methods = $accessors->map(fn (string $accessor, string $class): string => <<<PHP
                public function {$accessor}(): {$class}
                {
                    return new {$class}(\$this->client, \$this->options);
                }

            PHP)->join("\n");

        return DataClasses::HEADER.<<<PHP
            namespace JDias95\LaravelAsana;

            {$this->imports($accessors)}

            trait ProvidesEndpoints
            {
            {$methods}}

            PHP;
    }

    /** @param  Collection<string, string>  $accessors */
    private function facade(Collection $accessors): string
    {
        $methods = $accessors->map(fn (string $accessor, string $class): string => " * @method static {$class} {$accessor}()")->join("\n");

        return DataClasses::HEADER.<<<PHP
            namespace JDias95\LaravelAsana\Facades;

            use Illuminate\Support\Facades\Facade;
            use JDias95\LaravelAsana\AsanaManager;
            {$this->imports($accessors)}

            /**
             * @method static AsanaManager withToken(string \$token)
            {$methods}
             *
             * @see AsanaManager
             */
            final class Asana extends Facade
            {
                protected static function getFacadeAccessor(): string
                {
                    return AsanaManager::class;
                }
            }

            PHP;
    }

    /** @param  Collection<string, string>  $accessors */
    private function imports(Collection $accessors): string
    {
        return $accessors->keys()->map(fn (string $class): string => "use JDias95\LaravelAsana\Endpoints\\{$class};")->join("\n");
    }

    /** @param  Collection<array-key, mixed>  $value */
    private function json(Collection $value): string
    {
        return "{$value->toPrettyJson(JSON_UNESCAPED_SLASHES)}\n";
    }
}
