<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomFieldTableSetting;
use JDias95\LaravelAsana\Data\Table;
use JDias95\LaravelAsana\Endpoint;

final class Tables extends Endpoint
{
    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Table>
     *
     * @see https://developers.asana.com/reference/gettablesforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Table::class, $this->path('/workspaces/?/tables', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{name: string, workspace: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtable
     */
    public function create(array $data, array $fields = []): Table
    {
        return $this->client->object(Table::class, 'POST', '/tables', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettable
     */
    public function get(string $tableGid, array $fields = []): Table
    {
        return $this->client->object(Table::class, 'GET', $this->path('/tables/?', $tableGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, default_access_level?: 'admin'|'editor'|'commenter'|'viewer'}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetable
     */
    public function update(string $tableGid, array $data, array $fields = []): Table
    {
        return $this->client->object(Table::class, 'PUT', $this->path('/tables/?', $tableGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetable
     */
    public function delete(string $tableGid): void
    {
        $this->client->send('DELETE', $this->path('/tables/?', $tableGid), $this->options);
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
     * @see https://developers.asana.com/reference/addcustomfieldsettingfortable
     */
    public function addCustomFieldSetting(string $tableGid, array $data, array $fields = []): CustomFieldTableSetting
    {
        return $this->client->object(CustomFieldTableSetting::class, 'POST', $this->path('/tables/?/addCustomFieldSetting', $tableGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{custom_field: string}  $data
     *
     * @see https://developers.asana.com/reference/removecustomfieldsettingfortable
     */
    public function removeCustomFieldSetting(string $tableGid, array $data): void
    {
        $this->client->send('POST', $this->path('/tables/?/removeCustomFieldSetting', $tableGid), $this->options, data: $data);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomFieldTableSetting>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsettingsfortable
     */
    public function getCustomFieldSettings(string $tableGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomFieldTableSetting::class, $this->path('/tables/?/custom_field_settings', $tableGid), $this->options, query: $query, fields: $fields);
    }
}
