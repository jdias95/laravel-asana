<?php

namespace Asana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;

/** Writes the classes in src/Data, starting from the ones that endpoints return and following every record they mention. */
final class DataClasses
{
    public const string HEADER = "<?php\n\n// Generated from Asana's OpenAPI spec. Do not edit: run \"composer generate\".\n\n";

    /** @var array<string, array<string, mixed>|null> class => the schema it was found in, or null if the schema has a name */
    private array $classes = [];

    /** @var Collection<int, string> */
    private Collection $queue;

    /** @var array<string, array<string, mixed>> */
    private array $samples = [];

    public function __construct(private readonly Spec $spec, private readonly Naming $naming, private readonly OverrideRules $overrides)
    {
        $this->queue = Collection::make();
    }

    /** Asks for the class of a schema, and returns its name. */
    public function need(string $schema): string
    {
        return $this->add($this->naming->dataClass($schema));
    }

    /**
     * Records refer to each other in circles, so classes are built from a queue until none are left.
     *
     * @return Collection<string, string> path => PHP
     */
    public function build(): Collection
    {
        Collection::make($this->overrides->classes)->each(fn (string $class): string => $this->add($class));

        $files = Collection::make();

        while (($class = $this->queue->shift()) !== null) {
            $files->put("src/Data/{$class}.php", $this->write($class));
        }

        return $files;
    }

    /**
     * Made-up attributes that fill every property of each class. Call build() first.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public function samples(): Collection
    {
        return Collection::make($this->samples)->sortKeys();
    }

    /** @param  array<string, mixed>|null  $inline  the schema, if it has no name of its own */
    private function add(string $class, ?array $inline = null): string
    {
        if (! Arr::exists($this->classes, $class)) {
            $this->classes[$class] = $inline;
            $this->queue->push($class);
        }

        if ($this->classes[$class] !== $inline) {
            throw new RuntimeException("Two different records would both be called {$class}. Rename one in overrides.php.");
        }

        return $class;
    }

    private function write(string $class): string
    {
        $properties = $this->schemas($class)->map(fn (array $schema, string $name): DataProperty => $this->property($class, $name, $schema));

        if ($properties->isEmpty()) {
            throw new RuntimeException("{$class} has no properties. Check its schema in Asana's spec.");
        }

        $this->samples[$class] = $properties->map(fn (DataProperty $property): mixed => $property->sample)->all();

        $imports = $properties
            ->map(fn (DataProperty $property): ?string => match ($property->type) {
                '?CarbonImmutable' => "use Carbon\CarbonImmutable;\n",
                'Collection' => "use Illuminate\Support\Collection;\n",
                default => null,
            })
            ->push("use Asana\AsanaData;\n")
            ->whereNotNull()
            ->unique()
            ->sort()
            ->join('');
        $declarations = $properties->map(fn (DataProperty $property, string $name): string => $property->declaration($name))->join("\n");
        $assignments = $properties->map(fn (DataProperty $property, string $name): string => $property->assignment($name))->join("\n");

        return self::HEADER.<<<PHP
            namespace Asana\Data;

            {$imports}
            final readonly class {$class} extends AsanaData
            {
            {$declarations}
                /** @param  array<string, mixed>  \$attributes */
                public function __construct(array \$attributes)
                {
                    parent::__construct(\$attributes);

            {$assignments}
                }
            }

            PHP;
    }

    /**
     * The schema of every property, with the identity first and the rest in alphabetical order.
     *
     * @return Collection<string, array<string, mixed>>
     */
    private function schemas(string $class): Collection
    {
        $identity = ['gid' => 0, 'resource_type' => 1, 'name' => 2];

        $inline = $this->classes[$class];

        return Collection::make($inline === null ? $this->variants($class) : Arr::array($inline, 'properties'))
            ->filter(fn (array $schema, string $name): bool => Str::isMatch('/^[a-z_]\w*$/i', $name) && $name !== 'attributes')
            ->sortBy(fn (array $schema, string $name): array => [$identity[$name] ?? 3, $name]);
    }

    /**
     * Asana describes a record in up to four schemas. One class covers them all, because opt_fields can add any field to any of them.
     *
     * @return array<string, array<string, mixed>>
     */
    private function variants(string $class): array
    {
        $renamed = Collection::make($this->overrides->schemas)->filter(fn (string $name): bool => $name === $class)->keys();
        $names = $renamed->isEmpty() ? Collection::make(["{$class}Response", "{$class}Base", $class, "{$class}Compact"]) : $renamed;

        return $names
            ->filter(fn (string $name): bool => $this->spec->has($name))
            ->reduce(fn (array $all, string $name): array => $all + Arr::array($this->spec->flatten($this->spec->schema($name)), 'properties', []), []);
    }

    /** @param  array<string, mixed>  $schema */
    private function property(string $class, string $name, array $schema): DataProperty
    {
        if ($name === 'gid' && $this->classes[$class] === null && ! Collection::make($this->overrides->optionalGid)->contains($class)) {
            return new DataProperty('string', 'requiredString', 'text');
        }

        $flat = $this->spec->flatten($schema);

        if (Arr::array($flat, 'properties', []) !== []) {
            $model = $this->model($schema, $flat, $class.Str::studly($name));

            return new DataProperty("?{$model}", 'object', ['gid' => '1'], $model);
        }

        return match (Arr::get($flat, 'type')) {
            'string' => Arr::get($flat, 'format') === 'date-time' || Collection::make($this->overrides->dateTimes)->contains("{$class}.{$name}")
                ? new DataProperty('?CarbonImmutable', 'dateTime', '2026-01-02T03:04:05.000Z')
                : new DataProperty('?string', 'string', 'text'),
            'integer' => new DataProperty('?int', 'integer', 7),
            'number' => new DataProperty('int|float|null', 'number', 1.5),
            'boolean' => new DataProperty('?bool', 'boolean', true),
            'array' => $this->listProperty($class, $name, Arr::array($flat, 'items', [])),
            'object' => $this->untyped(),
            default => new DataProperty('mixed', 'raw', 'text'),
        };
    }

    /** @param  array<string, mixed>  $items */
    private function listProperty(string $class, string $name, array $items): DataProperty
    {
        $flat = $this->spec->flatten($items);

        if (Arr::array($flat, 'properties', []) !== []) {
            $model = $this->model($items, $flat, $class.Str::singular(Str::studly($name)));

            return new DataProperty('Collection', 'objects', [['gid' => '1']], $model, "Collection<int, {$model}>");
        }

        return Arr::get($flat, 'type') === 'string'
            ? new DataProperty('Collection', 'strings', ['text'], doc: 'Collection<int, string>')
            : $this->untyped();
    }

    private function untyped(): DataProperty
    {
        return new DataProperty('array', 'items', ['text'], doc: 'array<array-key, mixed>');
    }

    /**
     * The class for a nested record, named after its schema or, if it has none, after where it was found.
     *
     * @param  array<string, mixed>  $schema
     * @param  array<string, mixed>  $flat
     */
    private function model(array $schema, array $flat, string $fallback): string
    {
        $reference = $this->spec->reference($schema);

        return $reference === null ? $this->add($fallback, $flat) : $this->need($reference);
    }
}
