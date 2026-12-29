<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Agent;
use JDias95\LaravelAsana\Endpoint;

final class Agents extends Endpoint
{
    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Agent>
     *
     * @see https://developers.asana.com/reference/getagentsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Agent::class, $this->path('/workspaces/?/agents', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getagent
     */
    public function get(string $agentGid, array $fields = []): Agent
    {
        return $this->client->object(Agent::class, 'GET', $this->path('/agents/?', $agentGid), $this->options, fields: $fields);
    }
}
