<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\Reaction;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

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
