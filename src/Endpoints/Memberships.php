<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Membership;
use JDias95\LaravelAsana\Endpoint;

final class Memberships extends Endpoint
{
    /**
     * @param  array{
     *     parent?: string,
     *     member?: string,
     *     resource_subtype?: 'project_membership',
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Membership>
     *
     * @see https://developers.asana.com/reference/getmemberships
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Membership::class, '/memberships', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     access_level?: string,
     *     member?: string,
     *     parent?: string,
     *     role?: string,
     * }  $data
     *
     * @see https://developers.asana.com/reference/createmembership
     */
    public function create(array $data): Membership
    {
        return $this->client->object(Membership::class, 'POST', '/memberships', $this->options, data: $data);
    }

    /**
     * @see https://developers.asana.com/reference/getmembership
     */
    public function get(string $membershipGid): Membership
    {
        return $this->client->object(Membership::class, 'GET', $this->path('/memberships/?', $membershipGid), $this->options);
    }

    /**
     * @param  array{access_level?: string}  $data
     *
     * @see https://developers.asana.com/reference/updatemembership
     */
    public function update(string $membershipGid, array $data): Membership
    {
        return $this->client->object(Membership::class, 'PUT', $this->path('/memberships/?', $membershipGid), $this->options, data: $data);
    }

    /**
     * @see https://developers.asana.com/reference/deletemembership
     */
    public function delete(string $membershipGid): void
    {
        $this->client->send('DELETE', $this->path('/memberships/?', $membershipGid), $this->options);
    }
}
