<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\Job;
use Asana\Data\TaskTemplate;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

final class TaskTemplates extends Endpoint
{
    /**
     * @param  array{limit?: int, project?: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TaskTemplate>
     *
     * @see https://developers.asana.com/reference/gettasktemplates
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(TaskTemplate::class, '/task_templates', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettasktemplate
     */
    public function get(string $taskTemplateGid, array $fields = []): TaskTemplate
    {
        return $this->client->object(TaskTemplate::class, 'GET', $this->path('/task_templates/?', $taskTemplateGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetasktemplate
     */
    public function delete(string $taskTemplateGid): void
    {
        $this->client->send('DELETE', $this->path('/task_templates/?', $taskTemplateGid), $this->options);
    }

    /**
     * @param  array{name?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/instantiatetask
     */
    public function instantiate(string $taskTemplateGid, array $data, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'POST', $this->path('/task_templates/?/instantiateTask', $taskTemplateGid), $this->options, data: $data, fields: $fields);
    }
}
