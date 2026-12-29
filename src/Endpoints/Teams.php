<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Team;
use JDias95\LaravelAsana\Data\TeamMembership;
use JDias95\LaravelAsana\Endpoint;

final class Teams extends Endpoint
{
    /**
     * @param  array{
     *     name?: string,
     *     description?: string,
     *     html_description?: string,
     *     organization?: string,
     *     visibility?: 'secret'|'request_to_join'|'public',
     *     edit_team_name_or_description_access_level?: 'all_team_members'|'only_team_admins',
     *     edit_team_visibility_or_trash_team_access_level?: 'all_team_members'|'only_team_admins',
     *     member_invite_management_access_level?: 'all_team_members'|'only_team_admins',
     *     guest_invite_management_access_level?: 'all_team_members'|'only_team_admins',
     *     join_request_management_access_level?: 'all_team_members'|'only_team_admins',
     *     team_member_removal_access_level?: 'all_team_members'|'only_team_admins',
     *     team_content_management_access_level?: 'no_restriction'|'only_team_admins',
     *     endorsed?: bool,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createteam
     */
    public function create(array $data, array $fields = []): Team
    {
        return $this->client->object(Team::class, 'POST', '/teams', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getteam
     */
    public function get(string $teamGid, array $fields = []): Team
    {
        return $this->client->object(Team::class, 'GET', $this->path('/teams/?', $teamGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     description?: string,
     *     html_description?: string,
     *     organization?: string,
     *     visibility?: 'secret'|'request_to_join'|'public',
     *     edit_team_name_or_description_access_level?: 'all_team_members'|'only_team_admins',
     *     edit_team_visibility_or_trash_team_access_level?: 'all_team_members'|'only_team_admins',
     *     member_invite_management_access_level?: 'all_team_members'|'only_team_admins',
     *     guest_invite_management_access_level?: 'all_team_members'|'only_team_admins',
     *     join_request_management_access_level?: 'all_team_members'|'only_team_admins',
     *     team_member_removal_access_level?: 'all_team_members'|'only_team_admins',
     *     team_content_management_access_level?: 'no_restriction'|'only_team_admins',
     *     endorsed?: bool,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateteam
     */
    public function update(string $teamGid, array $data, array $fields = []): Team
    {
        return $this->client->object(Team::class, 'PUT', $this->path('/teams/?', $teamGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Team>
     *
     * @see https://developers.asana.com/reference/getteamsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Team::class, $this->path('/workspaces/?/teams', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int, organization: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Team>
     *
     * @see https://developers.asana.com/reference/getteamsforuser
     */
    public function getForUser(string $userGid, array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Team::class, $this->path('/users/?/teams', $userGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{user?: string, is_admin?: bool}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/adduserforteam
     */
    public function addUser(string $teamGid, array $data, array $fields = []): TeamMembership
    {
        return $this->client->object(TeamMembership::class, 'POST', $this->path('/teams/?/addUser', $teamGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{user?: string}  $data
     *
     * @see https://developers.asana.com/reference/removeuserforteam
     */
    public function removeUser(string $teamGid, array $data): void
    {
        $this->client->send('POST', $this->path('/teams/?/removeUser', $teamGid), $this->options, data: $data);
    }
}
