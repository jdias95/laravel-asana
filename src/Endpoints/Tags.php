<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Tag;
use JDias95\LaravelAsana\Endpoint;

final class Tags extends Endpoint
{
    /**
     * @param  array{limit?: int, workspace?: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Tag>
     *
     * @see https://developers.asana.com/reference/gettags
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Tag::class, '/tags', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|null,
     *     notes?: string,
     *     followers?: list<string>,
     *     workspace?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtag
     */
    public function create(array $data, array $fields = []): Tag
    {
        return $this->client->object(Tag::class, 'POST', '/tags', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettag
     */
    public function get(string $tagGid, array $fields = []): Tag
    {
        return $this->client->object(Tag::class, 'GET', $this->path('/tags/?', $tagGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|null, notes?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatetag
     */
    public function update(string $tagGid, array $data, array $fields = []): Tag
    {
        return $this->client->object(Tag::class, 'PUT', $this->path('/tags/?', $tagGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletetag
     */
    public function delete(string $tagGid): void
    {
        $this->client->send('DELETE', $this->path('/tags/?', $tagGid), $this->options);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Tag>
     *
     * @see https://developers.asana.com/reference/gettagsfortask
     */
    public function getForTask(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Tag::class, $this->path('/tasks/?/tags', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Tag>
     *
     * @see https://developers.asana.com/reference/gettagsforworkspace
     */
    public function getForWorkspace(string $workspaceGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Tag::class, $this->path('/workspaces/?/tags', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name?: string,
     *     color?: 'dark-pink'|'dark-green'|'dark-blue'|'dark-red'|'dark-teal'|'dark-brown'|'dark-orange'|'dark-purple'|'dark-warm-gray'|'light-pink'|'light-green'|'light-blue'|'light-red'|'light-teal'|'light-brown'|'light-orange'|'light-purple'|'light-warm-gray'|null,
     *     notes?: string,
     *     followers?: list<string>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createtagforworkspace
     */
    public function createForWorkspace(string $workspaceGid, array $data, array $fields = []): Tag
    {
        return $this->client->object(Tag::class, 'POST', $this->path('/workspaces/?/tags', $workspaceGid), $this->options, data: $data, fields: $fields);
    }
}
