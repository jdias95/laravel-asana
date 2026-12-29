<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Rate;
use JDias95\LaravelAsana\Data\RateOrPlaceholder;
use JDias95\LaravelAsana\Endpoint;

final class Rates extends Endpoint
{
    /**
     * @param  array{parent?: string, resource?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, RateOrPlaceholder>
     *
     * @see https://developers.asana.com/reference/getrates
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(RateOrPlaceholder::class, '/rates', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{parent: string, resource: string, rate: int|float}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createrate
     */
    public function create(array $data, array $fields = []): Rate
    {
        return $this->client->object(Rate::class, 'POST', '/rates', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getrate
     */
    public function get(string $rateGid, array $fields = []): Rate
    {
        return $this->client->object(Rate::class, 'GET', $this->path('/rates/?', $rateGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{rate?: int|float}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updaterate
     */
    public function update(string $rateGid, array $data, array $fields = []): Rate
    {
        return $this->client->object(Rate::class, 'PUT', $this->path('/rates/?', $rateGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleterate
     */
    public function delete(string $rateGid): void
    {
        $this->client->send('DELETE', $this->path('/rates/?', $rateGid), $this->options);
    }
}
