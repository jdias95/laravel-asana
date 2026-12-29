<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Http\Client\HttpClientException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Yaml\Yaml;

/** Asana's OpenAPI document. It has no licence, so it stays in the temp folder and never enters the package. */
final readonly class Spec
{
    private const string FILE = 'defs/asana_oas.yaml';

    /** @param  array<string, mixed>  $document */
    public function __construct(public string $commit, private array $document) {}

    public static function latestCommit(): string
    {
        try {
            return Http::get('https://api.github.com/repos/Asana/openapi/commits', ['path' => self::FILE, 'per_page' => 1])->throw()->json('0.sha');
        } catch (HttpClientException $exception) {
            throw new RuntimeException("Could not ask GitHub for Asana's newest spec. Check your connection.", previous: $exception);
        }
    }

    public static function download(string $commit): self
    {
        $cache = self::cachePath($commit);

        if (! File::exists($cache)) {
            try {
                $yaml = Http::timeout(60)->get("https://raw.githubusercontent.com/Asana/openapi/{$commit}/".self::FILE)->throw()->body();
            } catch (HttpClientException $exception) {
                throw new RuntimeException("Could not download Asana's spec at {$commit}. Check your connection and that the commit exists.", previous: $exception);
            }

            File::replace($cache, Collection::make(Arr::wrap(Yaml::parse($yaml)))->toJson());
        }

        return new self($commit, File::json($cache));
    }

    public static function cachePath(string $commit): string
    {
        return sys_get_temp_dir()."/laravel-asana-spec-{$commit}.json";
    }

    /**
     * Every operation, with its verb, path and parameters by name.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function operations(): Collection
    {
        return Collection::make(Arr::array($this->document, 'paths'))
            ->flatMap(fn (array $item, string $path): array => Collection::make(Arr::only($item, ['get', 'post', 'put', 'patch', 'delete']))
                ->map(fn (array $operation, string $verb): array => $this->operation($verb, $path, $operation, Arr::array($item, 'parameters', [])))
                ->values()
                ->all());
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  array<int, array<string, mixed>>  $sharedParameters
     * @return array<string, mixed>
     */
    private function operation(string $verb, string $path, array $operation, array $sharedParameters): array
    {
        $parameters = Collection::make([...$sharedParameters, ...Arr::array($operation, 'parameters', [])])
            ->map(fn (array $parameter): array => $this->resolve($parameter));

        return [
            ...$operation,
            'verb' => Str::upper($verb),
            'path' => $path,
            'parameters' => $parameters->keyBy('name')->all(),
        ];
    }

    public function has(string $schema): bool
    {
        return Arr::has($this->document, "components.schemas.{$schema}");
    }

    /** @return array<string, mixed> */
    public function schema(string $name): array
    {
        return Arr::array($this->document, "components.schemas.{$name}");
    }

    /**
     * Follows a $ref to what it points to.
     *
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    public function resolve(array $node): array
    {
        return Arr::has($node, '$ref')
            ? $this->resolve(Arr::array($this->document, Str::replace('/', '.', Str::after(Arr::string($node, '$ref'), '#/'))))
            : $node;
    }

    /**
     * The name of the schema a node points to. Asana wraps a $ref in allOf to describe it, so that counts too.
     *
     * @param  array<string, mixed>  $node
     */
    public function reference(array $node): ?string
    {
        $references = Collection::make([$node, ...Arr::array($node, 'allOf', [])])->pluck('$ref')->whereNotNull();

        return $references->count() === 1 ? Str::afterLast($references->first(), '/') : null;
    }

    /**
     * Merges $ref, allOf, oneOf and anyOf into one plain schema.
     *
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    public function flatten(array $node): array
    {
        $node = $this->resolve($node);
        $flat = Arr::except($node, 'allOf');

        foreach (Arr::array($node, 'allOf', []) as $part) {
            $part = $this->flatten($part);

            $flat = [
                ...$part,
                ...$flat,
                'properties' => Arr::array($flat, 'properties', []) + Arr::array($part, 'properties', []),
                'required' => [...Arr::array($flat, 'required', []), ...Arr::array($part, 'required', [])],
            ];
        }

        return $this->mergeVariants($this->mergeVariants($flat, 'oneOf'), 'anyOf');
    }

    /**
     * A record that can take several forms gets the properties of all of them. A union that includes a plain value stays as it is.
     *
     * @param  array<string, mixed>  $flat
     * @return array<string, mixed>
     */
    private function mergeVariants(array $flat, string $union): array
    {
        $variants = Collection::make(Arr::array($flat, $union, []))
            ->map(fn (array $variant): array => Arr::array($this->flatten($variant), 'properties', []));

        if ($variants->isEmpty() || $variants->contains([])) {
            return $flat;
        }

        return [
            ...Arr::except($flat, $union),
            'properties' => $variants->reduce($this->mergeProperties(...), Arr::array($flat, 'properties', [])),
        ];
    }

    /**
     * Variants that point one property at different records share only what every named record has.
     *
     * @param  array<string, array<string, mixed>>  $known
     * @param  array<string, array<string, mixed>>  $variant
     * @return array<string, array<string, mixed>>
     */
    private function mergeProperties(array $known, array $variant): array
    {
        foreach ($variant as $name => $property) {
            $existing = $known[$name] ?? $property;

            $known[$name] = $this->reference($existing) === $this->reference($property)
                ? $existing
                : ['$ref' => '#/components/schemas/AsanaNamedResource'];
        }

        return $known;
    }
}
