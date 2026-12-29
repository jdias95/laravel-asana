<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Allocation;
use JDias95\LaravelAsana\Endpoint;

final class Allocations extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getallocation
     */
    public function get(string $allocationGid, array $fields = []): Allocation
    {
        return $this->client->object(Allocation::class, 'GET', $this->path('/allocations/?', $allocationGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     start_date?: string,
     *     end_date?: string,
     *     effort?: array{type?: 'hours'|'percent', value?: int|float}|null,
     *     assignee?: string,
     *     parent?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateallocation
     */
    public function update(string $allocationGid, array $data, array $fields = []): Allocation
    {
        return $this->client->object(Allocation::class, 'PUT', $this->path('/allocations/?', $allocationGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteallocation
     */
    public function delete(string $allocationGid): void
    {
        $this->client->send('DELETE', $this->path('/allocations/?', $allocationGid), $this->options);
    }

    /**
     * @param  array{
     *     parent?: string,
     *     assignee?: string,
     *     workspace?: string,
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Allocation>
     *
     * @see https://developers.asana.com/reference/getallocations
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Allocation::class, '/allocations', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     start_date: string,
     *     end_date: string,
     *     effort?: array{type?: 'hours'|'percent', value?: int|float}|null,
     *     assignee: string,
     *     parent: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createallocation
     */
    public function create(array $data, array $fields = []): Allocation
    {
        return $this->client->object(Allocation::class, 'POST', '/allocations', $this->options, data: $data, fields: $fields);
    }
}
