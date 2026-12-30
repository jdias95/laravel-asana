<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Section;
use JDias95\LaravelAsana\Endpoint;

final class Sections extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getsection
     */
    public function get(string $sectionGid, array $fields = []): Section
    {
        return $this->client->object(Section::class, 'GET', $this->path('/sections/?', $sectionGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, insert_before?: string, insert_after?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatesection
     */
    public function update(string $sectionGid, array $data, array $fields = []): Section
    {
        return $this->client->object(Section::class, 'PUT', $this->path('/sections/?', $sectionGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletesection
     */
    public function delete(string $sectionGid): void
    {
        $this->client->send('DELETE', $this->path('/sections/?', $sectionGid), $this->options);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Section>
     *
     * @see https://developers.asana.com/reference/getsectionsforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Section::class, $this->path('/projects/?/sections', $projectGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{name: string, insert_before?: string, insert_after?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createsectionforproject
     */
    public function createForProject(string $projectGid, array $data, array $fields = []): Section
    {
        return $this->client->object(Section::class, 'POST', $this->path('/projects/?/sections', $projectGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{task: string, insert_before?: string, insert_after?: string}  $data
     *
     * @see https://developers.asana.com/reference/addtaskforsection
     */
    public function addTask(string $sectionGid, array $data): void
    {
        $this->client->send('POST', $this->path('/sections/?/addTask', $sectionGid), $this->options, data: $data);
    }

    /**
     * @param  array{section: string, before_section?: string, after_section?: string}  $data
     *
     * @see https://developers.asana.com/reference/insertsectionforproject
     */
    public function insertForProject(string $projectGid, array $data): void
    {
        $this->client->send('POST', $this->path('/projects/?/sections/insert', $projectGid), $this->options, data: $data);
    }
}
