<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Reaction;
use JDias95\LaravelAsana\Endpoint;

final class Reactions extends Endpoint
{
    /**
     * @param  array{limit?: int, target: string, emoji_base: string}  $query
     * @return LazyCollection<int, Reaction>
     *
     * @see https://developers.asana.com/reference/getreactionsonobject
     */
    public function getForObject(array $query): LazyCollection
    {
        return $this->client->paginate(Reaction::class, '/reactions', $this->options, query: $query);
    }
}
