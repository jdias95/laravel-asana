<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\GraphExport;
use JDias95\LaravelAsana\Data\ResourceExport;
use JDias95\LaravelAsana\Endpoint;

final class Exports extends Endpoint
{
    /**
     * @param  array{parent?: string}  $data
     *
     * @see https://developers.asana.com/reference/creategraphexport
     */
    public function createGraph(array $data): GraphExport
    {
        return $this->client->object(GraphExport::class, 'POST', '/exports/graph', $this->options, data: $data);
    }

    /**
     * @param  array{workspace?: string, export_request_parameters?: list<array{resource_type?: string, filters?: array{
     *     'assigned_by.any'?: list<string>,
     *     'assignee.any'?: list<string>,
     *     'commented_on_by.any'?: list<string>,
     *     'created_at.after'?: \DateTimeInterface|string,
     *     'created_at.before'?: \DateTimeInterface|string,
     *     'created_by.any'?: list<string>,
     *     'followers.any'?: list<string>,
     *     'liked_by.any'?: list<string>,
     *     'modified_at.after'?: \DateTimeInterface|string,
     *     'modified_at.before'?: \DateTimeInterface|string,
     * }, fields?: list<string>}>}  $data
     *
     * @see https://developers.asana.com/reference/createresourceexport
     */
    public function createResource(array $data): ResourceExport
    {
        return $this->client->object(ResourceExport::class, 'POST', '/exports/resource', $this->options, data: $data);
    }
}
