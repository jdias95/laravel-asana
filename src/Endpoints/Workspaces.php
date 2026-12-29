<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\User;
use JDias95\LaravelAsana\Data\Workspace;
use JDias95\LaravelAsana\Endpoint;

final class Workspaces extends Endpoint
{
    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Workspace>
     *
     * @see https://developers.asana.com/reference/getworkspaces
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Workspace::class, '/workspaces', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getworkspace
     */
    public function get(string $workspaceGid, array $fields = []): Workspace
    {
        return $this->client->object(Workspace::class, 'GET', $this->path('/workspaces/?', $workspaceGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateworkspace
     */
    public function update(string $workspaceGid, array $data, array $fields = []): Workspace
    {
        return $this->client->object(Workspace::class, 'PUT', $this->path('/workspaces/?', $workspaceGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{user?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/adduserforworkspace
     */
    public function addUser(string $workspaceGid, array $data, array $fields = []): User
    {
        return $this->client->object(User::class, 'POST', $this->path('/workspaces/?/addUser', $workspaceGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{user?: string}  $data
     *
     * @see https://developers.asana.com/reference/removeuserforworkspace
     */
    public function removeUser(string $workspaceGid, array $data): void
    {
        $this->client->send('POST', $this->path('/workspaces/?/removeUser', $workspaceGid), $this->options, data: $data);
    }
}
