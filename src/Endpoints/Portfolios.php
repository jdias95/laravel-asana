<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomFieldSetting;
use JDias95\LaravelAsana\Data\Job;
use JDias95\LaravelAsana\Data\Portfolio;
use JDias95\LaravelAsana\Data\PortfolioItem;
use JDias95\LaravelAsana\Endpoint;

final class Portfolios extends Endpoint
{
    /**
     * @param  array{
     *     limit?: int,
     *     workspace: string,
     *     owner?: string,
     *     custom_type?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Portfolio>
     *
     * @see https://developers.asana.com/reference/getportfolios
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Portfolio::class, '/portfolios', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_portfolio'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray',
     *     start_on?: string|null,
     *     due_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'viewer',
     *     public?: bool,
     *     workspace?: string,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createportfolio
     */
    public function create(array $data, array $fields = []): Portfolio
    {
        return $this->client->object(Portfolio::class, 'POST', '/portfolios', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getportfolio
     */
    public function get(string $portfolioGid, array $fields = []): Portfolio
    {
        return $this->client->object(Portfolio::class, 'GET', $this->path('/portfolios/?', $portfolioGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     resource_subtype?: 'default_portfolio'|'custom',
     *     archived?: bool,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray',
     *     start_on?: string|null,
     *     due_on?: string|null,
     *     default_access_level?: 'admin'|'editor'|'viewer',
     *     public?: bool,
     *     custom_fields?: array<array-key, mixed>,
     *     html_custom_fields?: array<array-key, mixed>,
     *     custom_type?: string|null,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateportfolio
     */
    public function update(string $portfolioGid, array $data, array $fields = []): Portfolio
    {
        return $this->client->object(Portfolio::class, 'PUT', $this->path('/portfolios/?', $portfolioGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteportfolio
     */
    public function delete(string $portfolioGid): void
    {
        $this->client->send('DELETE', $this->path('/portfolios/?', $portfolioGid), $this->options);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, PortfolioItem>
     *
     * @see https://developers.asana.com/reference/getitemsforportfolio
     */
    public function getItems(string $portfolioGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(PortfolioItem::class, $this->path('/portfolios/?/items', $portfolioGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{item: string, insert_before?: string, insert_after?: string}  $data
     *
     * @see https://developers.asana.com/reference/additemforportfolio
     */
    public function addItem(string $portfolioGid, array $data): void
    {
        $this->client->send('POST', $this->path('/portfolios/?/addItem', $portfolioGid), $this->options, data: $data);
    }

    /**
     * @param  array{item: string}  $data
     *
     * @see https://developers.asana.com/reference/removeitemforportfolio
     */
    public function removeItem(string $portfolioGid, array $data): void
    {
        $this->client->send('POST', $this->path('/portfolios/?/removeItem', $portfolioGid), $this->options, data: $data);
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
     * @see https://developers.asana.com/reference/addcustomfieldsettingforportfolio
     */
    public function addCustomFieldSetting(string $portfolioGid, array $data): CustomFieldSetting
    {
        return $this->client->object(CustomFieldSetting::class, 'POST', $this->path('/portfolios/?/addCustomFieldSetting', $portfolioGid), $this->options, data: $data);
    }

    /**
     * @param  array{custom_field: string}  $data
     *
     * @see https://developers.asana.com/reference/removecustomfieldsettingforportfolio
     */
    public function removeCustomFieldSetting(string $portfolioGid, array $data): void
    {
        $this->client->send('POST', $this->path('/portfolios/?/removeCustomFieldSetting', $portfolioGid), $this->options, data: $data);
    }

    /**
     * @param  array{members: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addmembersforportfolio
     */
    public function addMembers(string $portfolioGid, array $data, array $fields = []): Portfolio
    {
        return $this->client->object(Portfolio::class, 'POST', $this->path('/portfolios/?/addMembers', $portfolioGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{members: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/removemembersforportfolio
     */
    public function removeMembers(string $portfolioGid, array $data, array $fields = []): Portfolio
    {
        return $this->client->object(Portfolio::class, 'POST', $this->path('/portfolios/?/removeMembers', $portfolioGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{name: string, include?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/duplicateportfolio
     */
    public function duplicate(string $portfolioGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/portfolios/?/duplicate', $portfolioGid), $this->options, data: $data, fields: $fields);
    }
}
