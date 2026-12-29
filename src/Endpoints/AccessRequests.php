<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\AccessRequest;
use JDias95\LaravelAsana\Endpoint;

final class AccessRequests extends Endpoint
{
    /**
     * @param  array{target: string, user?: string}  $query
     * @param  list<string>  $fields
     * @return Collection<int, AccessRequest>
     *
     * @see https://developers.asana.com/reference/getaccessrequests
     */
    public function getAll(array $query, array $fields = []): Collection
    {
        return $this->client->collection(AccessRequest::class, 'GET', '/access_requests', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{target: string, message?: string|null}  $data
     *
     * @see https://developers.asana.com/reference/createaccessrequest
     */
    public function create(array $data): AccessRequest
    {
        return $this->client->object(AccessRequest::class, 'POST', '/access_requests', $this->options, data: $data);
    }

    /**
     * @see https://developers.asana.com/reference/approveaccessrequest
     */
    public function approve(string $accessRequestGid): void
    {
        $this->client->send('POST', $this->path('/access_requests/?/approve', $accessRequestGid), $this->options);
    }

    /**
     * @see https://developers.asana.com/reference/rejectaccessrequest
     */
    public function reject(string $accessRequestGid): void
    {
        $this->client->send('POST', $this->path('/access_requests/?/reject', $accessRequestGid), $this->options);
    }
}
