<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomFieldSetting;
use JDias95\LaravelAsana\Data\Goal;
use JDias95\LaravelAsana\Endpoint;

final class Goals extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getgoal
     */
    public function get(string $goalGid, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'GET', $this->path('/goals/?', $goalGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     html_notes?: string,
     *     notes?: string,
     *     due_on?: string|null,
     *     start_on?: string|null,
     *     is_workspace_level?: bool,
     *     liked?: bool,
     *     team?: string|null,
     *     workspace?: string,
     *     time_period?: string|null,
     *     owner?: string|null,
     *     status?: string|null,
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updategoal
     */
    public function update(string $goalGid, array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'PUT', $this->path('/goals/?', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletegoal
     */
    public function delete(string $goalGid): void
    {
        $this->client->send('DELETE', $this->path('/goals/?', $goalGid), $this->options);
    }

    /**
     * @param  array{
     *     portfolio?: string,
     *     project?: string,
     *     task?: string,
     *     is_workspace_level?: bool,
     *     team?: string,
     *     workspace?: string,
     *     time_periods?: list<string>,
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Goal>
     *
     * @see https://developers.asana.com/reference/getgoals
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Goal::class, '/goals', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     html_notes?: string,
     *     notes?: string,
     *     due_on?: string|null,
     *     start_on?: string|null,
     *     is_workspace_level?: bool,
     *     liked?: bool,
     *     team?: string|null,
     *     workspace?: string,
     *     time_period?: string|null,
     *     owner?: string|null,
     *     followers?: list<string>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/creategoal
     */
    public function create(array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'POST', '/goals', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     precision: int,
     *     unit: 'none'|'currency'|'percentage',
     *     currency_code?: string|null,
     *     initial_number_value?: int|float,
     *     target_number_value?: int|float,
     *     current_number_value?: int|float,
     *     progress_source?: 'manual'|'subgoal_progress'|'project_task_completion'|'project_milestone_completion'|'task_completion'|'external',
     *     is_custom_weight?: bool,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/creategoalmetric
     */
    public function createMetric(string $goalGid, array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'POST', $this->path('/goals/?/setMetric', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{current_number_value?: int|float}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updategoalmetric
     */
    public function updateMetric(string $goalGid, array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'POST', $this->path('/goals/?/setMetricCurrentValue', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{followers: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addfollowers
     */
    public function addFollowers(string $goalGid, array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'POST', $this->path('/goals/?/addFollowers', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{followers: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/removefollowers
     */
    public function removeFollowers(string $goalGid, array $data, array $fields = []): Goal
    {
        return $this->client->object(Goal::class, 'POST', $this->path('/goals/?/removeFollowers', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     * @return Collection<int, Goal>
     *
     * @see https://developers.asana.com/reference/getparentgoalsforgoal
     */
    public function getParents(string $goalGid, array $fields = []): Collection
    {
        return $this->client->collection(Goal::class, 'GET', $this->path('/goals/?/parentGoals', $goalGid), $this->options, fields: $fields);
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
     *
     * @see https://developers.asana.com/reference/addcustomfieldsettingforgoal
     */
    public function addCustomFieldSetting(string $goalGid, array $data): CustomFieldSetting
    {
        return $this->client->object(CustomFieldSetting::class, 'POST', $this->path('/goals/?/addCustomFieldSetting', $goalGid), $this->options, data: $data);
    }

    /**
     * @param  array{custom_field: string}  $data
     *
     * @see https://developers.asana.com/reference/removecustomfieldsettingforgoal
     */
    public function removeCustomFieldSetting(string $goalGid, array $data): void
    {
        $this->client->send('POST', $this->path('/goals/?/removeCustomFieldSetting', $goalGid), $this->options, data: $data);
    }
}
