<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomType;
use JDias95\LaravelAsana\Endpoint;

final class CustomTypes extends Endpoint
{
    /**
     * @param  array{project?: string, workspace?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomType>
     *
     * @see https://developers.asana.com/reference/getcustomtypes
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomType::class, '/custom_types', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getcustomtype
     */
    public function get(string $customTypeGid, array $fields = []): CustomType
    {
        return $this->client->object(CustomType::class, 'GET', $this->path('/custom_types/?', $customTypeGid), $this->options, fields: $fields);
    }
}
