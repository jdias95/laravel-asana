<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\OooEntry;
use JDias95\LaravelAsana\Endpoint;

final class OooEntries extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getoooentry
     */
    public function get(string $oooEntryGid, array $fields = []): OooEntry
    {
        return $this->client->object(OooEntry::class, 'GET', $this->path('/ooo_entries/?', $oooEntryGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{start_date?: string, end_date?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateoooentry
     */
    public function update(string $oooEntryGid, array $data, array $fields = []): OooEntry
    {
        return $this->client->object(OooEntry::class, 'PUT', $this->path('/ooo_entries/?', $oooEntryGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteoooentry
     */
    public function delete(string $oooEntryGid): void
    {
        $this->client->send('DELETE', $this->path('/ooo_entries/?', $oooEntryGid), $this->options);
    }

    /**
     * @param  array{
     *     user: string,
     *     workspace: string,
     *     limit?: int,
     *     start_date?: string,
     *     end_date?: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, OooEntry>
     *
     * @see https://developers.asana.com/reference/getoooentries
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(OooEntry::class, '/ooo_entries', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     start_date: string,
     *     end_date: string,
     *     user: string,
     *     workspace: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createoooentry
     */
    public function create(array $data, array $fields = []): OooEntry
    {
        return $this->client->object(OooEntry::class, 'POST', '/ooo_entries', $this->options, data: $data, fields: $fields);
    }
}
