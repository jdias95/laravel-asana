<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\TimePeriod;
use JDias95\LaravelAsana\Endpoint;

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
