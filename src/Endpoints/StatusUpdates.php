<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\StatusUpdate;
use JDias95\LaravelAsana\Endpoint;

final class StatusUpdates extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getstatus
     */
    public function get(string $statusUpdateGid, array $fields = []): StatusUpdate
    {
        return $this->client->object(StatusUpdate::class, 'GET', $this->path('/status_updates/?', $statusUpdateGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletestatus
     */
    public function delete(string $statusUpdateGid): void
    {
        $this->client->send('DELETE', $this->path('/status_updates/?', $statusUpdateGid), $this->options);
    }

    /**
     * @param  array{limit?: int, parent: string, created_since?: \DateTimeInterface|string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, StatusUpdate>
     *
     * @see https://developers.asana.com/reference/getstatusesforobject
     */
    public function getForObject(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(StatusUpdate::class, '/status_updates', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     title?: string,
     *     text: string,
     *     html_text?: string,
     *     status_type: 'on_track'|'at_risk'|'off_track'|'on_hold'|'complete'|'achieved'|'partial'|'missed'|'dropped',
     *     parent: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createstatusforobject
     */
    public function create(array $data, array $fields = []): StatusUpdate
    {
        return $this->client->object(StatusUpdate::class, 'POST', '/status_updates', $this->options, data: $data, fields: $fields);
    }
}
