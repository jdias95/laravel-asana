<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\WorkspaceMembership;
use JDias95\LaravelAsana\Endpoint;

final class WorkspaceMemberships extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getworkspacemembership
     */
    public function get(string $workspaceMembershipGid, array $fields = []): WorkspaceMembership
    {
        return $this->client->object(WorkspaceMembership::class, 'GET', $this->path('/workspace_memberships/?', $workspaceMembershipGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, WorkspaceMembership>
     *
     * @see https://developers.asana.com/reference/getworkspacemembershipsforuser
     */
    public function getForUser(string $userGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(WorkspaceMembership::class, $this->path('/users/?/workspace_memberships', $userGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{user?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, WorkspaceMembership>
     *
     * @see https://developers.asana.com/reference/getworkspacemembershipsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(WorkspaceMembership::class, $this->path('/workspaces/?/workspace_memberships', $workspaceGid), $this->options, query: $query, fields: $fields);
    }
}
