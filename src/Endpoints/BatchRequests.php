<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\Batch;
use JDias95\LaravelAsana\Endpoint;

final class BatchRequests extends Endpoint
{
    /**
     * @param  array{actions?: list<array{
     *     relative_path: string,
     *     method: 'get'|'post'|'put'|'delete'|'patch'|'head',
     *     data?: array<array-key, mixed>,
     *     options?: array{limit?: int, offset?: int, fields?: list<string>},
     * }>}  $data
     * @param  list<string>  $fields
     * @return Collection<int, Batch>
     *
     * @see https://developers.asana.com/reference/createbatchrequest
     */
    public function submit(array $data, array $fields = []): Collection
    {
        return $this->client->collection(Batch::class, 'POST', '/batch', $this->options, data: $data, fields: $fields);
    }
}
