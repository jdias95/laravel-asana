<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\ProjectBrief;
use JDias95\LaravelAsana\Endpoint;

final class ProjectBriefs extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getprojectbrief
     */
    public function get(string $projectBriefGid, array $fields = []): ProjectBrief
    {
        return $this->client->object(ProjectBrief::class, 'GET', $this->path('/project_briefs/?', $projectBriefGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{title?: string, html_text?: string, text?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateprojectbrief
     */
    public function update(string $projectBriefGid, array $data, array $fields = []): ProjectBrief
    {
        return $this->client->object(ProjectBrief::class, 'PUT', $this->path('/project_briefs/?', $projectBriefGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteprojectbrief
     */
    public function delete(string $projectBriefGid): void
    {
        $this->client->send('DELETE', $this->path('/project_briefs/?', $projectBriefGid), $this->options);
    }

    /**
     * @param  array{title?: string, html_text?: string, text?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createprojectbrief
     */
    public function create(string $projectGid, array $data, array $fields = []): ProjectBrief
    {
        return $this->client->object(ProjectBrief::class, 'POST', $this->path('/projects/?/project_briefs', $projectGid), $this->options, data: $data, fields: $fields);
    }
}
