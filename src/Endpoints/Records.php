<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\RecordItem;
use JDias95\LaravelAsana\Endpoint;

final class Records extends Endpoint
{
    /**
     * @param  array{limit?: int, modified_since?: \DateTimeInterface|string, sort_by?: 'created_at'}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, RecordItem>
     *
     * @see https://developers.asana.com/reference/getrecordsfortable
     */
    public function getForTable(string $tableGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(RecordItem::class, $this->path('/tables/?/records', $tableGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     text?: string,
     *     'teams.any'?: string,
     *     'followers.any'?: string,
     *     'followers.not'?: string,
     *     'tables.any'?: string,
     *     'tables.not'?: string,
     *     'tables.all'?: string,
     *     'created_on.before'?: string,
     *     'created_on.after'?: string,
     *     created_on?: string|null,
     *     'created_at.before'?: \DateTimeInterface|string,
     *     'created_at.after'?: \DateTimeInterface|string,
     *     sort_by?: 'created_at'|'modified_at',
     *     sort_ascending?: bool,
     * }  $query
     * @param  list<string>  $fields
     * @return Collection<int, RecordItem>
     *
     * @see https://developers.asana.com/reference/searchrecordsforworkspace
     */
    public function search(string $workspaceGid, array $query = [], array $fields = []): Collection
    {
        return $this->client->collection(RecordItem::class, 'GET', $this->path('/workspaces/?/records/search', $workspaceGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     name: string,
     *     table: string,
     *     custom_fields?: array<array-key, mixed>,
     *     unique_fingerprint?: string,
     *     default_access_level?: 'admin'|'editor'|'commenter'|'viewer',
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createrecord
     */
    public function create(array $data, array $fields = []): RecordItem
    {
        return $this->client->object(RecordItem::class, 'POST', '/records', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getrecord
     */
    public function get(string $recordGid, array $fields = []): RecordItem
    {
        return $this->client->object(RecordItem::class, 'GET', $this->path('/records/?', $recordGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{name?: string, default_access_level?: 'admin'|'editor'|'commenter'|'viewer', custom_fields?: array<array-key, mixed>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updaterecord
     */
    public function update(string $recordGid, array $data, array $fields = []): RecordItem
    {
        return $this->client->object(RecordItem::class, 'PUT', $this->path('/records/?', $recordGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleterecord
     */
    public function delete(string $recordGid): void
    {
        $this->client->send('DELETE', $this->path('/records/?', $recordGid), $this->options);
    }
}
