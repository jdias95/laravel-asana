<?php

namespace Asana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;

/** Writes one endpoint method from one operation. */
final readonly class MethodWriter
{
    private const string ID = '/\{(\w+)}/';

    public function __construct(private Spec $spec, private Shapes $shapes, private DataClasses $classes, private OverrideRules $overrides) {}

    /** @param  array<string, mixed>  $operation */
    public function write(string $name, array $operation): EndpointMethod
    {
        $reply = $this->reply($operation);
        [$send, $schema] = $this->result($operation, $reply);
        $class = $schema === null ? null : $this->classes->need($schema);

        $returns = match ($send) {
            'paginate' => 'LazyCollection',
            'collection' => 'Collection',
            default => $class ?? 'void',
        };
        $isList = Str::endsWith($returns, 'Collection');
        $parameters = $this->parameters($operation, isPaged: $send === 'paginate', returnsRecord: $class !== null);

        return new EndpointMethod(
            code: <<<PHP
                    /**
                {$this->docs($operation, $parameters, $isList ? "{$returns}<int, {$class}>" : null)}
                     */
                    public function {$name}({$parameters->pluck('declaration')->join(', ')}): {$returns}
                    {
                        {$this->statement($send, $class, $operation, $parameters)}
                    }

                PHP,
            imports: Collection::make([
                $isList ? "Illuminate\Support\\{$returns}" : null,
                $class === null ? null : "Asana\Data\\{$class}",
            ])->whereNotNull()->values()->all(),
            arguments: $parameters->pluck('argument')->whereNotNull()->values()->all(),
            returns: $class ?? 'void',
            list: $isList,
        );
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return array<string, mixed>
     */
    private function reply(array $operation): array
    {
        $response = $this->spec->resolve(Arr::get($operation, 'responses.200') ?? Arr::array($operation, 'responses.201'));

        return $this->spec->flatten(Arr::array($response, 'content.application/json.schema'));
    }

    /**
     * The client method to use, and the schema of the records it returns.
     *
     * @param  array<string, mixed>  $operation
     * @param  array<string, mixed>  $reply
     * @return array{string, ?string}
     */
    private function result(array $operation, array $reply): array
    {
        $data = Arr::array($reply, 'properties.data', []);
        $flat = $this->spec->flatten($data);
        $record = $this->spec->reference($data);
        $item = $this->spec->reference(Arr::array($data, 'items', []));

        return match (true) {
            Collection::make($this->overrides->emptyReplies)->contains($operation['operationId']) => ['send', null],
            $item !== null => [Arr::has($reply, 'properties.next_page') ? 'paginate' : 'collection', $item],
            $record !== null && Arr::array($flat, 'properties', []) !== [] => ['object', $record],
            $record === 'EmptyResponse', $data === ['type' => 'object'] => ['send', null],
            default => throw new RuntimeException("{$operation['operationId']} returns something the generator does not understand."),
        };
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return Collection<int, MethodParameter>
     */
    private function parameters(array $operation, bool $isPaged, bool $returnsRecord): Collection
    {
        $query = Collection::make(Arr::array($operation, 'parameters'))->where('in', 'query');
        $settings = $query->except(['opt_fields', 'opt_pretty', ...$isPaged ? ['offset'] : []]);

        return Collection::make([
            ...$this->ids($operation)->map(fn (string $id): MethodParameter => new MethodParameter("string {$id}", '1')),
            $this->dataParameter($operation),
            $settings->isEmpty() ? null : $this->queryParameter($operation, $settings),
            $returnsRecord && $query->has('opt_fields') ? new MethodParameter('array $fields = []', null, 'list<string>  $fields', 'fields: $fields') : null,
        ])->whereNotNull()->values();
    }

    /** @param  array<string, mixed>  $operation */
    private function dataParameter(array $operation): ?MethodParameter
    {
        if (! Arr::has($operation, 'requestBody')) {
            return null;
        }

        $content = Arr::array($this->spec->resolve(Arr::array($operation, 'requestBody')), 'content');

        if (! Arr::has($content, 'application/json')) {
            throw new RuntimeException("{$operation['operationId']} takes ".Collection::make($content)->keys()->first()
                .'. Write it by hand and list it under "handwritten" in overrides.php.');
        }

        $body = $this->spec->flatten(Arr::array($content, 'application/json.schema'));
        $data = $this->spec->flatten(Arr::array($body, 'properties.data', []));

        // Asana describes creating and updating with one schema, but an update needs only what changes.
        $shape = $this->shapes->of($operation['verb'] === 'PUT' ? Arr::except($data, 'required') : $data);

        return new MethodParameter('array $data', [], "{$shape}  \$data", 'data: $data');
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  Collection<string, array<string, mixed>>  $settings
     */
    private function queryParameter(array $operation, Collection $settings): MethodParameter
    {
        $required = $settings->where('required', true)->keys();
        $schemas = $settings->map(fn (array $setting, string $name): array => [
            ...Arr::array($setting, 'schema', []),
            ...Collection::make($this->overrides->dateTimes)->contains($name) ? ['format' => 'date-time'] : [],
        ]);
        $shape = $this->shapes->of(['properties' => $schemas->all(), 'required' => $required->all()]);

        // PHPStan cannot describe a key such as "custom_fields.{gid}.value", so any key has to be allowed.
        if (Collection::make($this->overrides->customFieldFilters)->contains($operation['operationId'])) {
            $shape = "{$shape}|array<string, mixed>";
        }

        return new MethodParameter(
            $required->isEmpty() ? 'array $query = []' : 'array $query',
            $required->isEmpty() ? null : $required->mapWithKeys(fn (string $name): array => [$name => '1'])->all(),
            "{$shape}  \$query",
            'query: $query',
        );
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  Collection<int, MethodParameter>  $parameters
     */
    private function docs(array $operation, Collection $parameters, ?string $returns): string
    {
        $lines = Collection::make([
            ...$parameters->pluck('doc')->whereNotNull()->map(fn (string $doc): string => "@param  {$doc}"),
            $returns === null ? null : "@return {$returns}",
            Arr::boolean($operation, 'deprecated', false) ? '@deprecated by Asana.' : null,
            '@see https://developers.asana.com/reference/'.Str::lower(Arr::string($operation, 'operationId')),
        ])->whereNotNull()->join("\n");

        return '     * '.Str::replace("\n", "\n     * ", $lines);
    }

    /**
     * @param  array<string, mixed>  $operation
     * @param  Collection<int, MethodParameter>  $parameters
     */
    private function statement(string $send, ?string $class, array $operation, Collection $parameters): string
    {
        $arguments = Collection::make([
            $class === null ? null : "{$class}::class",
            $send === 'paginate' ? null : "'{$operation['verb']}'",
            $this->uri($operation),
            '$this->options',
        ])->concat($parameters->pluck('call')->all())->push($this->overrides->paging[Arr::string($operation, 'operationId')] ?? null)->whereNotNull()->join(', ');

        return ($class === null ? '' : 'return ')."\$this->client->{$send}({$arguments});";
    }

    /** @param  array<string, mixed>  $operation */
    private function uri(array $operation): string
    {
        $path = Arr::string($operation, 'path');
        $ids = $this->ids($operation);

        return $ids->isEmpty() ? "'{$path}'" : "\$this->path('".Str::replaceMatches(self::ID, '?', $path)."', {$ids->join(', ')})";
    }

    /**
     * The variable for each ID in the path.
     *
     * @param  array<string, mixed>  $operation
     * @return Collection<int, non-falsy-string>
     */
    private function ids(array $operation): Collection
    {
        return Str::matchAll(self::ID, Arr::string($operation, 'path'))->values()->map(fn (string $id): string => '$'.Str::camel($id));
    }
}
