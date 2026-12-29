<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\ProjectStatus;
use JDias95\LaravelAsana\Endpoint;

final class ProjectStatuses extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getprojectstatus
     */
    public function get(string $projectStatusGid, array $fields = []): ProjectStatus
    {
        return $this->client->object(ProjectStatus::class, 'GET', $this->path('/project_statuses/?', $projectStatusGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteprojectstatus
     */
    public function delete(string $projectStatusGid): void
    {
        $this->client->send('DELETE', $this->path('/project_statuses/?', $projectStatusGid), $this->options);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectStatus>
     *
     * @see https://developers.asana.com/reference/getprojectstatusesforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectStatus::class, $this->path('/projects/?/project_statuses', $projectGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     title?: string,
     *     text?: string,
     *     html_text?: string,
     *     color: 'green'|'yellow'|'red'|'blue'|'complete',
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createprojectstatusforproject
     */
    public function createForProject(string $projectGid, array $data, array $fields = []): ProjectStatus
    {
        return $this->client->object(ProjectStatus::class, 'POST', $this->path('/projects/?/project_statuses', $projectGid), $this->options, data: $data, fields: $fields);
    }
}
