<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\GoalRelationship;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

final class GoalRelationships extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getgoalrelationship
     */
    public function get(string $goalRelationshipGid, array $fields = []): GoalRelationship
    {
        return $this->client->object(GoalRelationship::class, 'GET', $this->path('/goal_relationships/?', $goalRelationshipGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{contribution_weight?: int|float}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updategoalrelationship
     */
    public function update(string $goalRelationshipGid, array $data, array $fields = []): GoalRelationship
    {
        return $this->client->object(GoalRelationship::class, 'PUT', $this->path('/goal_relationships/?', $goalRelationshipGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int, supported_goal: string, resource_subtype?: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, GoalRelationship>
     *
     * @see https://developers.asana.com/reference/getgoalrelationships
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(GoalRelationship::class, '/goal_relationships', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     supporting_resource: string,
     *     insert_before?: string,
     *     insert_after?: string,
     *     contribution_weight?: int|float,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/addsupportingrelationship
     */
    public function addSupportingRelationship(string $goalGid, array $data, array $fields = []): GoalRelationship
    {
        return $this->client->object(GoalRelationship::class, 'POST', $this->path('/goals/?/addSupportingRelationship', $goalGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{supporting_resource: string}  $data
     *
     * @see https://developers.asana.com/reference/removesupportingrelationship
     */
    public function removeSupportingRelationship(string $goalGid, array $data): void
    {
        $this->client->send('POST', $this->path('/goals/?/removeSupportingRelationship', $goalGid), $this->options, data: $data);
    }
}
