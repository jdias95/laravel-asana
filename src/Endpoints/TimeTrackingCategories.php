<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\TimeTrackingCategory;
use JDias95\LaravelAsana\Data\TimeTrackingEntry;
use JDias95\LaravelAsana\Endpoint;

final class TimeTrackingCategories extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettimetrackingcategory
     */
    public function get(string $timeTrackingCategoryGid, array $fields = []): TimeTrackingCategory
    {
        return $this->client->object(TimeTrackingCategory::class, 'GET', $this->path('/time_tracking_categories/?', $timeTrackingCategoryGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, color?: 'none'|'red'|'orange'|'yellow-orange'|'yellow'|'yellow-green'|'green'|'blue-green'|'aqua'|'blue'|'indigo'|'purple'|'magenta'|'hot-pink'|'pink'|'cool-gray', is_archived?: bool}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetimetrackingcategory
     */
    public function update(string $timeTrackingCategoryGid, array $data, array $fields = []): TimeTrackingCategory
    {
        return $this->client->object(TimeTrackingCategory::class, 'PUT', $this->path('/time_tracking_categories/?', $timeTrackingCategoryGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetimetrackingcategory
     */
    public function delete(string $timeTrackingCategoryGid): void
    {
        $this->client->send('DELETE', $this->path('/time_tracking_categories/?', $timeTrackingCategoryGid), $this->options);
    }

    /**
     * @param  array{start_date?: string, end_date?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimeTrackingEntry>
     *
     * @see https://developers.asana.com/reference/gettimetrackingentriesfortimetrackingcategory
     */
    public function getTimeTrackingEntries(string $timeTrackingCategoryGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimeTrackingEntry::class, $this->path('/time_tracking_categories/?/time_tracking_entries', $timeTrackingCategoryGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{workspace: string, is_archived?: bool, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimeTrackingCategory>
     *
     * @see https://developers.asana.com/reference/gettimetrackingcategories
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimeTrackingCategory::class, '/time_tracking_categories', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{name: string, color?: 'none'|'red'|'orange'|'yellow-orange'|'yellow'|'yellow-green'|'green'|'blue-green'|'aqua'|'blue'|'indigo'|'purple'|'magenta'|'hot-pink'|'pink'|'cool-gray', workspace: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtimetrackingcategory
     */
    public function create(array $data, array $fields = []): TimeTrackingCategory
    {
        return $this->client->object(TimeTrackingCategory::class, 'POST', '/time_tracking_categories', $this->options, data: $data, fields: $fields);
    }
}
