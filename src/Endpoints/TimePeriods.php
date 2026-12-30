<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\TimePeriod;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

final class TimePeriods extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/gettimeperiod
     */
    public function get(string $timePeriodGid, array $fields = []): TimePeriod
    {
        return $this->client->object(TimePeriod::class, 'GET', $this->path('/time_periods/?', $timePeriodGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     start_on?: string,
     *     end_on?: string,
     *     workspace: string,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, TimePeriod>
     *
     * @see https://developers.asana.com/reference/gettimeperiods
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(TimePeriod::class, '/time_periods', $this->options, query: $query, fields: $fields);
    }
}
