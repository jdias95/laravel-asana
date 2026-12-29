<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\TeamMembership;
use JDias95\LaravelAsana\Endpoint;

final class TeamMemberships extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getteammembership
     */
    public function get(string $teamMembershipGid, array $fields = []): TeamMembership
    {
        return $this->client->object(TeamMembership::class, 'GET', $this->path('/team_memberships/?', $teamMembershipGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     team?: string,
     *     user?: string,
     *     workspace?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TeamMembership>
     *
     * @see https://developers.asana.com/reference/getteammemberships
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TeamMembership::class, '/team_memberships', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TeamMembership>
     *
     * @see https://developers.asana.com/reference/getteammembershipsforteam
     */
    public function getForTeam(string $teamGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TeamMembership::class, $this->path('/teams/?/team_memberships', $teamGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int, workspace: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TeamMembership>
     *
     * @see https://developers.asana.com/reference/getteammembershipsforuser
     */
    public function getForUser(string $userGid, array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(TeamMembership::class, $this->path('/users/?/team_memberships', $userGid), $this->options, query: $query, fields: $fields);
    }
}
