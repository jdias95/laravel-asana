<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\TimesheetApprovalStatus;
use JDias95\LaravelAsana\Endpoint;

final class TimesheetApprovalStatuses extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettimesheetapprovalstatus
     */
    public function get(string $timesheetApprovalStatusGid, array $fields = []): TimesheetApprovalStatus
    {
        return $this->client->object(TimesheetApprovalStatus::class, 'GET', $this->path('/timesheet_approval_statuses/?', $timesheetApprovalStatusGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{approval_status?: 'submitted'|'draft'|'approved'|'rejected', message?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetimesheetapprovalstatus
     */
    public function update(string $timesheetApprovalStatusGid, array $data, array $fields = []): TimesheetApprovalStatus
    {
        return $this->client->object(TimesheetApprovalStatus::class, 'PUT', $this->path('/timesheet_approval_statuses/?', $timesheetApprovalStatusGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     workspace: string,
     *     user?: string,
     *     from_date?: string,
     *     to_date?: string,
     *     approval_statuses?: string,
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimesheetApprovalStatus>
     *
     * @see https://developers.asana.com/reference/gettimesheetapprovalstatuses
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimesheetApprovalStatus::class, '/timesheet_approval_statuses', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     user: string,
     *     workspace: string,
     *     start_date: string,
     *     end_date: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtimesheetapprovalstatus
     */
    public function create(array $data, array $fields = []): TimesheetApprovalStatus
    {
        return $this->client->object(TimesheetApprovalStatus::class, 'POST', '/timesheet_approval_statuses', $this->options, data: $data, fields: $fields);
    }
}
