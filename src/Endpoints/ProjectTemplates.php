<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Job;
use JDias95\LaravelAsana\Data\ProjectTemplate;
use JDias95\LaravelAsana\Endpoint;

final class ProjectTemplates extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getprojecttemplate
     */
    public function get(string $projectTemplateGid, array $fields = []): ProjectTemplate
    {
        return $this->client->object(ProjectTemplate::class, 'GET', $this->path('/project_templates/?', $projectTemplateGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteprojecttemplate
     */
    public function delete(string $projectTemplateGid): void
    {
        $this->client->send('DELETE', $this->path('/project_templates/?', $projectTemplateGid), $this->options);
    }

    /**
     * @param  array{workspace?: string, team?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectTemplate>
     *
     * @see https://developers.asana.com/reference/getprojecttemplates
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectTemplate::class, '/project_templates', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectTemplate>
     *
     * @see https://developers.asana.com/reference/getprojecttemplatesforteam
     */
    public function getForTeam(string $teamGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectTemplate::class, $this->path('/teams/?/project_templates', $teamGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name: string,
     *     team?: string,
     *     public?: bool,
     *     privacy_setting?: 'public_to_workspace'|'private_to_team'|'private',
     *     is_strict?: bool,
     *     requested_dates?: list<array{gid?: string, value?: \DateTimeInterface|string|null}>,
     *     requested_roles?: list<array{gid?: string, value?: string}>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/instantiateproject
     */
    public function instantiate(string $projectTemplateGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/project_templates/?/instantiateProject', $projectTemplateGid), $this->options, data: $data, fields: $fields);
    }
}
