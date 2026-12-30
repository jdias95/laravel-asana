<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomFieldSetting;
use JDias95\LaravelAsana\Data\Job;
use JDias95\LaravelAsana\Data\Project;
use JDias95\LaravelAsana\Data\TaskCount;
use JDias95\LaravelAsana\Endpoint;

final class Projects extends Endpoint
{
    /**
     * @param  array{
     *     limit?: int,
     *     workspace?: string,
     *     team?: string,
     *     archived?: bool,
     *     custom_type?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Project>
     *
     * @see https://developers.asana.com/reference/getprojects
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Project::class, '/projects', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_project'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|'none'|null,
     *     icon?: 'list'|'board'|'timeline'|'calendar'|'rocket'|'people'|'graph'|'star'|'bug'|'light_bulb'|'globe'|'gear'|'notebook'|'computer'|'check'|'target'|'html'|'megaphone'|'chat_bubbles'|'briefcase'|'page_layout'|'mountain_flag'|'puzzle'|'presentation'|'line_and_symbols'|'speed_dial'|'ribbon'|'shoe'|'shopping_basket'|'map'|'ticket'|'coins'|null,
     *     current_status?: array{
     *         title?: string,
     *         text?: string,
     *         html_text?: string,
     *         color?: 'green'|'yellow'|'red'|'blue'|'complete',
     *         author?: array{name?: string},
     *         created_by?: array{name?: string},
     *     }|null,
     *     current_status_update?: array{title?: string}|null,
     *     default_view?: 'list'|'board'|'calendar'|'timeline',
     *     due_date?: string|null,
     *     due_on?: string|null,
     *     html_notes?: string,
     *     notes?: string,
     *     public?: bool,
     *     privacy_setting?: 'public_to_workspace'|'private_to_team'|'private',
     *     start_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'commenter'|'viewer',
     *     minimum_access_level_for_customization?: 'admin'|'editor',
     *     minimum_access_level_for_sharing?: 'admin'|'editor',
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     *     followers?: string,
     *     owner?: string|null,
     *     team?: string,
     *     workspace?: string,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createproject
     */
    public function create(array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', '/projects', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getproject
     */
    public function get(string $projectGid, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'GET', $this->path('/projects/?', $projectGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_project'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|'none'|null,
     *     icon?: 'list'|'board'|'timeline'|'calendar'|'rocket'|'people'|'graph'|'star'|'bug'|'light_bulb'|'globe'|'gear'|'notebook'|'computer'|'check'|'target'|'html'|'megaphone'|'chat_bubbles'|'briefcase'|'page_layout'|'mountain_flag'|'puzzle'|'presentation'|'line_and_symbols'|'speed_dial'|'ribbon'|'shoe'|'shopping_basket'|'map'|'ticket'|'coins'|null,
     *     current_status?: array{
     *         title?: string,
     *         text?: string,
     *         html_text?: string,
     *         color?: 'green'|'yellow'|'red'|'blue'|'complete',
     *         author?: array{name?: string},
     *         created_by?: array{name?: string},
     *     }|null,
     *     current_status_update?: array{title?: string}|null,
     *     default_view?: 'list'|'board'|'calendar'|'timeline',
     *     due_date?: string|null,
     *     due_on?: string|null,
     *     html_notes?: string,
     *     notes?: string,
     *     public?: bool,
     *     privacy_setting?: 'public_to_workspace'|'private_to_team'|'private',
     *     start_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'commenter'|'viewer',
     *     minimum_access_level_for_customization?: 'admin'|'editor',
     *     minimum_access_level_for_sharing?: 'admin'|'editor',
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     *     followers?: string,
     *     owner?: string|null,
     *     team?: string,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateproject
     */
    public function update(string $projectGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'PUT', $this->path('/projects/?', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteproject
     */
    public function delete(string $projectGid): void
    {
        $this->client->send('DELETE', $this->path('/projects/?', $projectGid), $this->options);
    }

    /**
     * @param  array{name: string, include?: string, schedule_dates?: array{should_skip_weekends?: bool, due_on?: string, start_on?: string}}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/duplicateproject
     */
    public function duplicate(string $projectGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/projects/?/duplicate', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int, include_inherited_projects?: bool}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Project>
     *
     * @see https://developers.asana.com/reference/getprojectsfortask
     */
    public function getForTask(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Project::class, $this->path('/tasks/?/projects', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int, archived?: bool}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Project>
     *
     * @see https://developers.asana.com/reference/getprojectsforteam
     */
    public function getForTeam(string $teamGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Project::class, $this->path('/teams/?/projects', $teamGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_project'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|'none'|null,
     *     icon?: 'list'|'board'|'timeline'|'calendar'|'rocket'|'people'|'graph'|'star'|'bug'|'light_bulb'|'globe'|'gear'|'notebook'|'computer'|'check'|'target'|'html'|'megaphone'|'chat_bubbles'|'briefcase'|'page_layout'|'mountain_flag'|'puzzle'|'presentation'|'line_and_symbols'|'speed_dial'|'ribbon'|'shoe'|'shopping_basket'|'map'|'ticket'|'coins'|null,
     *     current_status?: array{
     *         title?: string,
     *         text?: string,
     *         html_text?: string,
     *         color?: 'green'|'yellow'|'red'|'blue'|'complete',
     *         author?: array{name?: string},
     *         created_by?: array{name?: string},
     *     }|null,
     *     current_status_update?: array{title?: string}|null,
     *     default_view?: 'list'|'board'|'calendar'|'timeline',
     *     due_date?: string|null,
     *     due_on?: string|null,
     *     html_notes?: string,
     *     notes?: string,
     *     public?: bool,
     *     privacy_setting?: 'public_to_workspace'|'private_to_team'|'private',
     *     start_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'commenter'|'viewer',
     *     minimum_access_level_for_customization?: 'admin'|'editor',
     *     minimum_access_level_for_sharing?: 'admin'|'editor',
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     *     followers?: string,
     *     owner?: string|null,
     *     team?: string,
     *     workspace?: string,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createprojectforteam
     */
    public function createForTeam(string $teamGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/teams/?/projects', $teamGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int, archived?: bool}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Project>
     *
     * @see https://developers.asana.com/reference/getprojectsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Project::class, $this->path('/workspaces/?/projects', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_project'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|'none'|null,
     *     icon?: 'list'|'board'|'timeline'|'calendar'|'rocket'|'people'|'graph'|'star'|'bug'|'light_bulb'|'globe'|'gear'|'notebook'|'computer'|'check'|'target'|'html'|'megaphone'|'chat_bubbles'|'briefcase'|'page_layout'|'mountain_flag'|'puzzle'|'presentation'|'line_and_symbols'|'speed_dial'|'ribbon'|'shoe'|'shopping_basket'|'map'|'ticket'|'coins'|null,
     *     current_status?: array{
     *         title?: string,
     *         text?: string,
     *         html_text?: string,
     *         color?: 'green'|'yellow'|'red'|'blue'|'complete',
     *         author?: array{name?: string},
     *         created_by?: array{name?: string},
     *     }|null,
     *     current_status_update?: array{title?: string}|null,
     *     default_view?: 'list'|'board'|'calendar'|'timeline',
     *     due_date?: string|null,
     *     due_on?: string|null,
     *     html_notes?: string,
     *     notes?: string,
     *     public?: bool,
     *     privacy_setting?: 'public_to_workspace'|'private_to_team'|'private',
     *     start_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'commenter'|'viewer',
     *     minimum_access_level_for_customization?: 'admin'|'editor',
     *     minimum_access_level_for_sharing?: 'admin'|'editor',
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     *     followers?: string,
     *     owner?: string|null,
     *     team?: string,
     *     workspace?: string,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createprojectforworkspace
     */
    public function createForWorkspace(string $workspaceGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/workspaces/?/projects', $workspaceGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     text?: string,
     *     sort_by?: 'due_date'|'created_at'|'completed_at'|'modified_at'|'relevance',
     *     sort_ascending?: bool,
     *     completed?: bool,
     *     'teams.any'?: string,
     *     'owner.any'?: string,
     *     'members.any'?: string,
     *     'members.not'?: string,
     *     'portfolios.any'?: string,
     *     completed_on?: string|null,
     *     'completed_on.before'?: string,
     *     'completed_on.after'?: string,
     *     'completed_at.before'?: \DateTimeInterface|string,
     *     'completed_at.after'?: \DateTimeInterface|string,
     *     created_on?: string|null,
     *     'created_on.before'?: string,
     *     'created_on.after'?: string,
     *     'created_at.before'?: \DateTimeInterface|string,
     *     'created_at.after'?: \DateTimeInterface|string,
     *     due_on?: string|null,
     *     'due_on.before'?: string,
     *     'due_on.after'?: string,
     *     'due_at.before'?: \DateTimeInterface|string,
     *     'due_at.after'?: \DateTimeInterface|string,
     *     start_on?: string|null,
     *     'start_on.before'?: string,
     *     'start_on.after'?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return Collection<int, Project>
     *
     * @see https://developers.asana.com/reference/searchprojectsforworkspace
     */
    public function search(string $workspaceGid, array $query = [], array $fields = []): Collection
    {
        return $this->client->collection(Project::class, 'GET', $this->path('/workspaces/?/projects/search', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     custom_field: string|array{
     *         name?: string,
     *         enum_options?: list<array<array-key, mixed>>,
     *         id_prefix?: string|null,
     *         input_restrictions?: list<'task'|'project'|'portfolio'|'goal'|'team'|'record'|'note'|'customrecordtype'|'commandticket'|'serviceticket'|'contact'|'release'|'article'|'page'|'meeting'|'artifact'>,
     *         is_formula_field?: bool,
     *         is_lookup_field?: bool,
     *         date_value?: array{date?: string, date_time?: string}|null,
     *         enum_value?: array{name?: string, enabled?: bool, color?: string}|null,
     *         multi_enum_values?: list<array<array-key, mixed>>,
     *         number_value?: int|float|null,
     *         text_value?: string|null,
     *         description?: string,
     *         precision?: int,
     *         format?: 'currency'|'identifier'|'percentage'|'custom'|'duration'|'none',
     *         currency_code?: string|null,
     *         custom_label?: string|null,
     *         custom_label_position?: 'prefix'|'suffix'|null,
     *         has_notifications_enabled?: bool,
     *         workspace: string,
     *         owned_by_app?: bool,
     *         people_value?: list<string>,
     *         reference_value?: list<string>,
     *         resource_subtype: 'text'|'enum'|'multi_enum'|'number'|'date'|'people'|'reference',
     *     },
     *     is_important?: bool,
     *     insert_before?: string,
     *     insert_after?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addcustomfieldsettingforproject
     */
    public function addCustomFieldSetting(string $projectGid, array $data, array $fields = []): CustomFieldSetting
    {
        return $this->client->object(CustomFieldSetting::class, 'POST', $this->path('/projects/?/addCustomFieldSetting', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{custom_field: string}  $data
     *
     * @see https://developers.asana.com/reference/removecustomfieldsettingforproject
     */
    public function removeCustomFieldSetting(string $projectGid, array $data): void
    {
        $this->client->send('POST', $this->path('/projects/?/removeCustomFieldSetting', $projectGid), $this->options, data: $data);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettaskcountsforproject
     */
    public function getTaskCounts(string $projectGid, array $fields = []): TaskCount
    {
        return $this->client->object(TaskCount::class, 'GET', $this->path('/projects/?/task_counts', $projectGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{members: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addmembersforproject
     */
    public function addMembers(string $projectGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/projects/?/addMembers', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{members: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/removemembersforproject
     */
    public function removeMembers(string $projectGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/projects/?/removeMembers', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{followers: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addfollowersforproject
     */
    public function addFollowers(string $projectGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/projects/?/addFollowers', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{followers: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/removefollowersforproject
     */
    public function removeFollowers(string $projectGid, array $data, array $fields = []): Project
    {
        return $this->client->object(Project::class, 'POST', $this->path('/projects/?/removeFollowers', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     name: string,
     *     team?: string,
     *     workspace?: string,
     *     public: bool,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/projectsaveastemplate
     */
    public function saveAsTemplate(string $projectGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/projects/?/saveAsTemplate', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/rollupproject
     */
    public function rollup(string $projectGid, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/projects/?/rollup', $projectGid), $this->options, fields: $fields);
    }
}
