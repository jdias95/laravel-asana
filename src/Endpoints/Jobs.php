<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\Job;
use JDias95\LaravelAsana\Endpoint;

final class Jobs extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getjob
     */
    public function get(string $jobGid, array $fields = []): Job
    {
        return $this->client->object(Job::class, 'GET', $this->path('/jobs/?', $jobGid), $this->options, fields: $fields);
    }
}
