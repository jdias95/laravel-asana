<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final readonly class Naming
{
    public function __construct(private OverrideRules $overrides) {}

    /** The endpoint class for a tag. */
    public function endpoint(string $tag): string
    {
        return $this->overrides->endpoints[$tag][0] ?? Str::studly($tag);
    }

    /** The method on the facade that returns the endpoint. */
    public function accessor(string $tag): string
    {
        return $this->overrides->endpoints[$tag][1] ?? Str::camel($tag);
    }

    /**
     * The operation ID without the endpoint's own name: getTasksForProject on Tasks is getForProject.
     *
     * @param  array<string, mixed>  $operation
     */
    public function method(string $tag, array $operation): string
    {
        $id = Arr::string($operation, 'operationId');

        if (Arr::has($this->overrides->methods, $id)) {
            return $this->overrides->methods[$id];
        }

        $verb = Str::match('/^[a-z]+/', $id);
        $rest = Str::of($id)->after($verb);
        $plural = Str::studly($tag);
        $noun = Collection::make([$plural, Str::singular($plural)])
            ->first(fn (string $noun): bool => $rest->isMatch($this->wholeWord($noun)));

        if ($noun !== null) {
            $rest = $rest->replaceMatches($this->wholeWord($noun), '', 1);
        }

        $name = "{$verb}{$rest->replaceMatches('/(For|From|To)$/', '')}";
        $returnsEverything = $name === 'get' && $noun === $plural && ! Str::endsWith(Arr::string($operation, 'path'), '}');

        return $returnsEverything ? 'getAll' : $name;
    }

    /** One class covers every variant of a record, because opt_fields can add any field to any of them. */
    public function dataClass(string $schema): string
    {
        return $this->overrides->schemas[$schema] ?? Str::of($schema)->replaceMatches('/(Response|Compact|Base)+$/', '')->value();
    }

    /** Matches a name inside a longer StudlyCase one, but not the start of another word. */
    private function wholeWord(string $noun): string
    {
        return "/{$noun}(?=[A-Z]|$)/";
    }
}
