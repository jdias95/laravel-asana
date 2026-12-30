<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Reference;
use JDias95\LaravelAsana\Data\User;
use JDias95\LaravelAsana\Endpoint;

final class Users extends Endpoint
{
    /**
     * @param  array{workspace?: string, team?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, User>
     *
     * @see https://developers.asana.com/reference/getusers
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(User::class, '/users', $this->options, query: $query, fields: $fields, limitNeeds: ['workspace', 'team']);
    }

    /**
     * @param  array{workspace?: string}  $query
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getuser
     */
    public function get(string $userGid, array $query = [], array $fields = []): User
    {
        return $this->client->object(User::class, 'GET', $this->path('/users/?', $userGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{name?: string, custom_fields?: array<array-key, mixed>, html_custom_fields?: array<array-key, mixed>}  $data
     * @param  array{workspace?: string}  $query
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateuser
     */
    public function update(string $userGid, array $data, array $query = [], array $fields = []): User
    {
        return $this->client->object(User::class, 'PUT', $this->path('/users/?', $userGid), $this->options, data: $data, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int, resource_type: 'portfolio'|'project'|'tag'|'task'|'user'|'project_template', workspace: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Reference>
     *
     * @see https://developers.asana.com/reference/getfavoritesforuser
     */
    public function getFavorites(string $userGid, array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Reference::class, $this->path('/users/?/favorites', $userGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{offset?: string}  $query
     * @param  list<string>  $fields
     * @return Collection<int, User>
     *
     * @see https://developers.asana.com/reference/getusersforteam
     */
    public function getForTeam(string $teamGid, array $query = [], array $fields = []): Collection
    {
        return $this->client->collection(User::class, 'GET', $this->path('/teams/?/users', $teamGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{offset?: string}  $query
     * @param  list<string>  $fields
     * @return Collection<int, User>
     *
     * @see https://developers.asana.com/reference/getusersforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): Collection
    {
        return $this->client->collection(User::class, 'GET', $this->path('/workspaces/?/users', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getuserforworkspace
     */
    public function getOneForWorkspace(string $workspaceGid, string $userGid, array $fields = []): User
    {
        return $this->client->object(User::class, 'GET', $this->path('/workspaces/?/users/?', $workspaceGid, $userGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, custom_fields?: array<array-key, mixed>, html_custom_fields?: array<array-key, mixed>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateuserforworkspace
     */
    public function updateForWorkspace(string $workspaceGid, string $userGid, array $data, array $fields = []): User
    {
        return $this->client->object(User::class, 'PUT', $this->path('/workspaces/?/users/?', $workspaceGid, $userGid), $this->options, data: $data, fields: $fields);
    }
}
