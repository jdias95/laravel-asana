<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\TimeTrackingEntry;
use JDias95\LaravelAsana\Endpoint;

final class TimeTrackingEntries extends Endpoint
{
    /**
     * @param  array{limit?: int, entered_on_start_date?: string, entered_on_end_date?: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimeTrackingEntry>
     *
     * @see https://developers.asana.com/reference/gettimetrackingentriesfortask
     */
    public function getForTask(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimeTrackingEntry::class, $this->path('/tasks/?/time_tracking_entries', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     duration_minutes?: int,
     *     entered_on?: string,
     *     attributable_to?: string,
     *     assignee?: string,
     *     billable_status?: 'billable'|'nonBillable'|'notApplicable',
     *     description?: string,
     *     categories?: list<string>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtimetrackingentry
     */
    public function create(string $taskGid, array $data, array $fields = []): TimeTrackingEntry
    {
        return $this->client->object(TimeTrackingEntry::class, 'POST', $this->path('/tasks/?/time_tracking_entries', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettimetrackingentry
     */
    public function get(string $timeTrackingEntryGid, array $fields = []): TimeTrackingEntry
    {
        return $this->client->object(TimeTrackingEntry::class, 'GET', $this->path('/time_tracking_entries/?', $timeTrackingEntryGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     duration_minutes?: int,
     *     entered_on?: string,
     *     attributable_to?: string,
     *     assignee?: string,
     *     billable_status?: 'billable'|'nonBillable'|'notApplicable',
     *     description?: string,
     *     categories?: list<string>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetimetrackingentry
     */
    public function update(string $timeTrackingEntryGid, array $data, array $fields = []): TimeTrackingEntry
    {
        return $this->client->object(TimeTrackingEntry::class, 'PUT', $this->path('/time_tracking_entries/?', $timeTrackingEntryGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetimetrackingentry
     */
    public function delete(string $timeTrackingEntryGid): void
    {
        $this->client->send('DELETE', $this->path('/time_tracking_entries/?', $timeTrackingEntryGid), $this->options);
    }

    /**
     * @param  array{
     *     task?: string,
     *     attributable_to?: string,
     *     portfolio?: string,
     *     user?: string,
     *     assignee?: string,
     *     workspace?: string,
     *     entered_on_start_date?: string,
     *     entered_on_end_date?: string,
     *     timesheet_approval_status?: string,
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimeTrackingEntry>
     *
     * @see https://developers.asana.com/reference/gettimetrackingentries
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimeTrackingEntry::class, '/time_tracking_entries', $this->options, query: $query, fields: $fields);
    }
}
