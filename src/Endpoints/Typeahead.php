<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\Reference;
use JDias95\LaravelAsana\Endpoint;

final class Typeahead extends Endpoint
{
    /**
     * @param  array{
     *     resource_type: 'actor'|'agent'|'custom_field'|'goal'|'project'|'project_template'|'portfolio'|'tag'|'task'|'team'|'user',
     *     type?: 'custom_field'|'portfolio'|'project'|'tag'|'task'|'user',
     *     query?: string,
     *     count?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return Collection<int, Reference>
     *
     * @see https://developers.asana.com/reference/typeaheadforworkspace
     */
    public function search(string $workspaceGid, array $query, array $fields = []): Collection
    {
        return $this->client->collection(Reference::class, 'GET', $this->path('/workspaces/?/typeahead', $workspaceGid), $this->options, query: $query, fields: $fields);
    }
}
