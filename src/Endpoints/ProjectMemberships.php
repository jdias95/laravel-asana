<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\ProjectMembership;
use JDias95\LaravelAsana\Data\ProjectMembershipNormal;
use JDias95\LaravelAsana\Endpoint;

final class ProjectMemberships extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getprojectmembership
     */
    public function get(string $projectMembershipGid, array $fields = []): ProjectMembershipNormal
    {
        return $this->client->object(ProjectMembershipNormal::class, 'GET', $this->path('/project_memberships/?', $projectMembershipGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{user?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectMembership>
     *
     * @see https://developers.asana.com/reference/getprojectmembershipsforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectMembership::class, $this->path('/projects/?/project_memberships', $projectGid), $this->options, query: $query, fields: $fields);
    }
}
