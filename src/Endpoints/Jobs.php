<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\Job;
use Asana\Endpoint;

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
