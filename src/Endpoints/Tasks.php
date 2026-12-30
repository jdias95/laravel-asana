<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\Job;
use Asana\Data\Task;
use Asana\Data\TaskDependency;
use Asana\Endpoint;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

final class Tasks extends Endpoint
{
    /**
     * @param  array{
     *     limit?: int,
     *     assignee?: string,
     *     project?: string,
     *     section?: string,
     *     workspace?: string,
     *     completed_since?: \DateTimeInterface|string,
     *     modified_since?: \DateTimeInterface|string,
     *     custom_type?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/gettasks
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, '/tasks', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_task'|'milestone'|'approval'|'custom',
     *     approval_status?: 'pending'|'approved'|'rejected'|'changes_requested',
     *     assignee_status?: 'today'|'upcoming'|'later'|'new'|'inbox',
     *     completed?: bool,
     *     due_at?: \DateTimeInterface|string|null,
     *     due_on?: string|null,
     *     external?: array{gid?: string, data?: string},
     *     html_notes?: string,
     *     liked?: bool,
     *     notes?: string,
     *     start_at?: \DateTimeInterface|string|null,
     *     start_on?: string|null,
     *     assignee?: string|null,
     *     assignee_section?: string|null,
     *     custom_fields?: array<array-key, mixed>,
     *     custom_type?: string|null,
     *     custom_type_status_option?: string|null,
     *     html_custom_fields?: array<array-key, mixed>,
     *     parent?: string|null,
     *     followers?: list<string>,
     *     projects?: list<string>,
     *     tags?: list<string>,
     *     workspace?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtask
     */
    public function create(array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'POST', '/tasks', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettask
     */
    public function get(string $taskGid, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'GET', $this->path('/tasks/?', $taskGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_task'|'milestone'|'approval'|'custom',
     *     approval_status?: 'pending'|'approved'|'rejected'|'changes_requested',
     *     assignee_status?: 'today'|'upcoming'|'later'|'new'|'inbox',
     *     completed?: bool,
     *     due_at?: \DateTimeInterface|string|null,
     *     due_on?: string|null,
     *     external?: array{gid?: string, data?: string},
     *     html_notes?: string,
     *     liked?: bool,
     *     notes?: string,
     *     start_at?: \DateTimeInterface|string|null,
     *     start_on?: string|null,
     *     assignee?: string|null,
     *     assignee_section?: string|null,
     *     custom_fields?: array<array-key, mixed>,
     *     custom_type?: string|null,
     *     custom_type_status_option?: string|null,
     *     html_custom_fields?: array<array-key, mixed>,
     *     parent?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetask
     */
    public function update(string $taskGid, array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'PUT', $this->path('/tasks/?', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetask
     */
    public function delete(string $taskGid): void
    {
        $this->client->send('DELETE', $this->path('/tasks/?', $taskGid), $this->options);
    }

    /**
     * @param  array{name?: string, include?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/duplicatetask
     */
    public function duplicate(string $taskGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/tasks/?/duplicate', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{completed_since?: \DateTimeInterface|string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/gettasksforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, $this->path('/projects/?/tasks', $projectGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int, completed_since?: \DateTimeInterface|string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/gettasksforsection
     */
    public function getForSection(string $sectionGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, $this->path('/sections/?/tasks', $sectionGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/gettasksfortag
     */
    public function getForTag(string $tagGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, $this->path('/tags/?/tasks', $tagGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{completed_since?: \DateTimeInterface|string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/gettasksforusertasklist
     */
    public function getForUserTaskList(string $userTaskListGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, $this->path('/user_task_lists/?/tasks', $userTaskListGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Task>
     *
     * @see https://developers.asana.com/reference/getsubtasksfortask
     */
    public function getSubtasks(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Task::class, $this->path('/tasks/?/subtasks', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_task'|'milestone'|'approval'|'custom',
     *     approval_status?: 'pending'|'approved'|'rejected'|'changes_requested',
     *     assignee_status?: 'today'|'upcoming'|'later'|'new'|'inbox',
     *     completed?: bool,
     *     due_at?: \DateTimeInterface|string|null,
     *     due_on?: string|null,
     *     external?: array{gid?: string, data?: string},
     *     html_notes?: string,
     *     liked?: bool,
     *     notes?: string,
     *     start_at?: \DateTimeInterface|string|null,
     *     start_on?: string|null,
     *     assignee?: string|null,
     *     assignee_section?: string|null,
     *     custom_fields?: array<array-key, mixed>,
     *     custom_type?: string|null,
     *     custom_type_status_option?: string|null,
     *     html_custom_fields?: array<array-key, mixed>,
     *     parent?: string|null,
     *     followers?: list<string>,
     *     projects?: list<string>,
     *     tags?: list<string>,
     *     workspace?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createsubtaskfortask
     */
    public function createSubtask(string $taskGid, array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'POST', $this->path('/tasks/?/subtasks', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{parent: string|null, insert_after?: string|null, insert_before?: string|null}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/setparentfortask
     */
    public function setParent(string $taskGid, array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'POST', $this->path('/tasks/?/setParent', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TaskDependency>
     *
     * @see https://developers.asana.com/reference/getdependenciesfortask
     */
    public function getDependencies(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TaskDependency::class, $this->path('/tasks/?/dependencies', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{dependencies?: list<string>, dependency_type?: 'finish_to_start'|'finish_to_finish'|'start_to_start'|'start_to_finish'}  $data
     *
     * @see https://developers.asana.com/reference/adddependenciesfortask
     */
    public function addDependencies(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/addDependencies', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{dependencies?: list<string>}  $data
     *
     * @see https://developers.asana.com/reference/removedependenciesfortask
     */
    public function removeDependencies(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/removeDependencies', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TaskDependency>
     *
     * @see https://developers.asana.com/reference/getdependentsfortask
     */
    public function getDependents(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TaskDependency::class, $this->path('/tasks/?/dependents', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{dependents?: list<string>, dependency_type?: 'finish_to_start'|'finish_to_finish'|'start_to_start'|'start_to_finish'}  $data
     *
     * @see https://developers.asana.com/reference/adddependentsfortask
     */
    public function addDependents(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/addDependents', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{dependents?: list<string>}  $data
     *
     * @see https://developers.asana.com/reference/removedependentsfortask
     */
    public function removeDependents(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/removeDependents', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{
     *     project: string,
     *     insert_after?: string|null,
     *     insert_before?: string|null,
     *     section?: string|null,
     * }  $data
     *
     * @see https://developers.asana.com/reference/addprojectfortask
     */
    public function addProject(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/addProject', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{project: string}  $data
     *
     * @see https://developers.asana.com/reference/removeprojectfortask
     */
    public function removeProject(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/removeProject', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{tag: string}  $data
     *
     * @see https://developers.asana.com/reference/addtagfortask
     */
    public function addTag(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/addTag', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{tag: string}  $data
     *
     * @see https://developers.asana.com/reference/removetagfortask
     */
    public function removeTag(string $taskGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tasks/?/removeTag', $taskGid), $this->options, data: $data);
    }

    /**
     * @param  array{followers: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addfollowersfortask
     */
    public function addFollowers(string $taskGid, array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'POST', $this->path('/tasks/?/addFollowers', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{followers: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/removefollowerfortask
     */
    public function removeFollowers(string $taskGid, array $data, array $fields = []): Task
    {
        return $this->client->object(Task::class, 'POST', $this->path('/tasks/?/removeFollowers', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/rolluptask
     */
    public function rollup(string $taskGid, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/tasks/?/rollup', $taskGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/gettaskforcustomid
     */
    public function getByCustomId(string $workspaceGid, string $customId): Task
    {
        return $this->client->object(Task::class, 'GET', $this->path('/workspaces/?/tasks/custom_id/?', $workspaceGid, $customId), $this->options);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     text?: string,
     *     resource_subtype?: 'default_task'|'milestone'|'approval'|'custom',
     *     'assignee.any'?: string,
     *     'assignee.not'?: string,
     *     'portfolios.any'?: string,
     *     'projects.any'?: string,
     *     'projects.not'?: string,
     *     'projects.all'?: string,
     *     'sections.any'?: string,
     *     'sections.not'?: string,
     *     'sections.all'?: string,
     *     'tags.any'?: string,
     *     'tags.not'?: string,
     *     'tags.all'?: string,
     *     'teams.any'?: string,
     *     'followers.any'?: string,
     *     'followers.not'?: string,
     *     'created_by.any'?: string,
     *     'created_by.not'?: string,
     *     'assigned_by.any'?: string,
     *     'assigned_by.not'?: string,
     *     'liked_by.not'?: string,
     *     'commented_on_by.not'?: string,
     *     'due_on.before'?: string,
     *     'due_on.after'?: string,
     *     due_on?: string|null,
     *     'due_at.before'?: \DateTimeInterface|string,
     *     'due_at.after'?: \DateTimeInterface|string,
     *     'start_on.before'?: string,
     *     'start_on.after'?: string,
     *     start_on?: string|null,
     *     'created_on.before'?: string,
     *     'created_on.after'?: string,
     *     created_on?: string|null,
     *     'created_at.before'?: \DateTimeInterface|string,
     *     'created_at.after'?: \DateTimeInterface|string,
     *     'completed_on.before'?: string,
     *     'completed_on.after'?: string,
     *     completed_on?: string|null,
     *     'completed_at.before'?: \DateTimeInterface|string,
     *     'completed_at.after'?: \DateTimeInterface|string,
     *     'modified_on.before'?: string,
     *     'modified_on.after'?: string,
     *     modified_on?: string|null,
     *     'modified_at.before'?: \DateTimeInterface|string,
     *     'modified_at.after'?: \DateTimeInterface|string,
     *     is_blocking?: bool,
     *     is_blocked?: bool,
     *     has_attachment?: bool,
     *     completed?: bool,
     *     is_subtask?: bool,
     *     sort_by?: 'due_date'|'created_at'|'completed_at'|'likes'|'modified_at'|'relevance',
     *     sort_ascending?: bool,
     * }|array<string, mixed>  $query
     * @param  list<string>  $fields
     * @return Collection<int, Task>
     *
     * @see https://developers.asana.com/reference/searchtasksforworkspace
     */
    public function search(string $workspaceGid, array $query = [], array $fields = []): Collection
    {
        return $this->client->collection(Task::class, 'GET', $this->path('/workspaces/?/tasks/search', $workspaceGid), $this->options, query: $query, fields: $fields);
    }
}
