<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\RbacRole;
use JDias95\LaravelAsana\Endpoint;

final class Roles extends Endpoint
{
    /**
     * @param  array{limit?: int, workspace: string, archived?: bool}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, RbacRole>
     *
     * @see https://developers.asana.com/reference/getroles
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(RbacRole::class, '/roles', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name: string,
     *     description: string,
     *     is_standard_role?: bool,
     *     base_role_type: 'guest'|'member'|'admin'|'super_admin'|'csm',
     *     permissions?: array{
     *         create_app_authorization?: bool,
     *         create_pat_authorization?: bool,
     *         share_goal_with_domain?: bool,
     *         share_portfolios_with_org?: bool,
     *         assign_roles?: bool,
     *         manage_roles?: bool,
     *         export_project_data?: bool,
     *         task_deletion_policy?: 'all'|'owned'|'none',
     *         download_mobile_attachments?: bool,
     *         import_data?: bool,
     *         create_global_custom_fields?: bool,
     *         upload_attachments?: bool,
     *         create_team?: bool,
     *         allowed_guest_invites?: 'all'|'none',
     *         create_and_edit_ai_automations?: bool,
     *         proactive_ai?: bool,
     *         standard_ai?: bool,
     *         create_and_edit_ai_teammates?: bool,
     *         share_teams_with_org?: bool,
     *         create_goal?: bool,
     *         create_project?: bool,
     *         project_deletion_policy?: 'all'|'owned'|'none',
     *         create_read_only_link?: bool,
     *         create_portfolio?: bool,
     *         view_public_teams?: bool,
     *         team_deletion_policy?: 'all'|'owned'|'none',
     *         view_shared_with_org_projects?: bool,
     *         view_shared_with_org_tasks?: bool,
     *         view_shared_with_org_portfolios?: bool,
     *     },
     *     workspace: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createrole
     */
    public function create(array $data, array $fields = []): RbacRole
    {
        return $this->client->object(RbacRole::class, 'POST', '/roles', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getrole
     */
    public function get(string $roleGid, array $fields = []): RbacRole
    {
        return $this->client->object(RbacRole::class, 'GET', $this->path('/roles/?', $roleGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     description?: string,
     *     is_standard_role?: bool,
     *     base_role_type?: 'guest'|'member'|'admin'|'super_admin'|'csm',
     *     permissions?: array{
     *         create_app_authorization?: bool,
     *         create_pat_authorization?: bool,
     *         share_goal_with_domain?: bool,
     *         share_portfolios_with_org?: bool,
     *         assign_roles?: bool,
     *         manage_roles?: bool,
     *         export_project_data?: bool,
     *         task_deletion_policy?: 'all'|'owned'|'none',
     *         download_mobile_attachments?: bool,
     *         import_data?: bool,
     *         create_global_custom_fields?: bool,
     *         upload_attachments?: bool,
     *         create_team?: bool,
     *         allowed_guest_invites?: 'all'|'none',
     *         create_and_edit_ai_automations?: bool,
     *         proactive_ai?: bool,
     *         standard_ai?: bool,
     *         create_and_edit_ai_teammates?: bool,
     *         share_teams_with_org?: bool,
     *         create_goal?: bool,
     *         create_project?: bool,
     *         project_deletion_policy?: 'all'|'owned'|'none',
     *         create_read_only_link?: bool,
     *         create_portfolio?: bool,
     *         view_public_teams?: bool,
     *         team_deletion_policy?: 'all'|'owned'|'none',
     *         view_shared_with_org_projects?: bool,
     *         view_shared_with_org_tasks?: bool,
     *         view_shared_with_org_portfolios?: bool,
     *     },
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updaterole
     */
    public function update(string $roleGid, array $data, array $fields = []): RbacRole
    {
        return $this->client->object(RbacRole::class, 'PUT', $this->path('/roles/?', $roleGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleterole
     */
    public function delete(string $roleGid): void
    {
        $this->client->send('DELETE', $this->path('/roles/?', $roleGid), $this->options);
    }
}
