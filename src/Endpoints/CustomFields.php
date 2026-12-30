<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomField;
use JDias95\LaravelAsana\Data\EnumOption;
use JDias95\LaravelAsana\Endpoint;

final class CustomFields extends Endpoint
{
    /**
     * @param  array{
     *     name?: string,
     *     enum_options?: list<array{name?: string, enabled?: bool, color?: string}>,
     *     id_prefix?: string|null,
     *     input_restrictions?: list<'task'|'project'|'portfolio'|'goal'|'team'|'record'|'note'|'customrecordtype'|'commandticket'|'serviceticket'|'contact'|'release'|'article'|'page'|'meeting'|'artifact'>,
     *     is_formula_field?: bool,
     *     is_lookup_field?: bool,
     *     date_value?: array{date?: string, date_time?: string}|null,
     *     enum_value?: array{name?: string, enabled?: bool, color?: string}|null,
     *     multi_enum_values?: list<array{name?: string, enabled?: bool, color?: string}>,
     *     number_value?: int|float|null,
     *     text_value?: string|null,
     *     description?: string,
     *     precision?: int,
     *     format?: 'currency'|'identifier'|'percentage'|'custom'|'duration'|'none',
     *     currency_code?: string|null,
     *     custom_label?: string|null,
     *     custom_label_position?: 'prefix'|'suffix'|null,
     *     has_notifications_enabled?: bool,
     *     workspace: string,
     *     owned_by_app?: bool,
     *     people_value?: list<string>,
     *     reference_value?: list<string>,
     *     resource_subtype: 'text'|'enum'|'multi_enum'|'number'|'date'|'people'|'reference',
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createcustomfield
     */
    public function create(array $data, array $fields = []): CustomField
    {
        return $this->client->object(CustomField::class, 'POST', '/custom_fields', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getcustomfield
     */
    public function get(string $customFieldGid, array $fields = []): CustomField
    {
        return $this->client->object(CustomField::class, 'GET', $this->path('/custom_fields/?', $customFieldGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     enum_options?: list<array{name?: string, enabled?: bool, color?: string}>,
     *     id_prefix?: string|null,
     *     input_restrictions?: list<'task'|'project'|'portfolio'|'goal'|'team'|'record'|'note'|'customrecordtype'|'commandticket'|'serviceticket'|'contact'|'release'|'article'|'page'|'meeting'|'artifact'>,
     *     is_formula_field?: bool,
     *     is_lookup_field?: bool,
     *     date_value?: array{date?: string, date_time?: string}|null,
     *     enum_value?: array{name?: string, enabled?: bool, color?: string}|null,
     *     multi_enum_values?: list<array{name?: string, enabled?: bool, color?: string}>,
     *     number_value?: int|float|null,
     *     text_value?: string|null,
     *     description?: string,
     *     precision?: int,
     *     format?: 'currency'|'identifier'|'percentage'|'custom'|'duration'|'none',
     *     currency_code?: string|null,
     *     custom_label?: string|null,
     *     custom_label_position?: 'prefix'|'suffix'|null,
     *     has_notifications_enabled?: bool,
     *     workspace?: string,
     *     owned_by_app?: bool,
     *     people_value?: list<string>,
     *     reference_value?: list<string>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatecustomfield
     */
    public function update(string $customFieldGid, array $data, array $fields = []): CustomField
    {
        return $this->client->object(CustomField::class, 'PUT', $this->path('/custom_fields/?', $customFieldGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletecustomfield
     */
    public function delete(string $customFieldGid): void
    {
        $this->client->send('DELETE', $this->path('/custom_fields/?', $customFieldGid), $this->options);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomField>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomField::class, $this->path('/workspaces/?/custom_fields', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name: string,
     *     enabled?: bool,
     *     color?: string,
     *     insert_before?: string,
     *     insert_after?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createenumoptionforcustomfield
     */
    public function createEnumOption(string $customFieldGid, array $data, array $fields = []): EnumOption
    {
        return $this->client->object(EnumOption::class, 'POST', $this->path('/custom_fields/?/enum_options', $customFieldGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{enum_option: string, before_enum_option?: string, after_enum_option?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/insertenumoptionforcustomfield
     */
    public function insertEnumOption(string $customFieldGid, array $data, array $fields = []): EnumOption
    {
        return $this->client->object(EnumOption::class, 'POST', $this->path('/custom_fields/?/enum_options/insert', $customFieldGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{name?: string, enabled?: bool, color?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateenumoption
     */
    public function updateEnumOption(string $enumOptionGid, array $data, array $fields = []): EnumOption
    {
        return $this->client->object(EnumOption::class, 'PUT', $this->path('/enum_options/?', $enumOptionGid), $this->options, data: $data, fields: $fields);
    }
}
