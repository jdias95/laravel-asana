<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\CustomFieldSetting;
use JDias95\LaravelAsana\Endpoint;

final class CustomFieldSettings extends Endpoint
{
    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomFieldSetting>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsettingsforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomFieldSetting::class, $this->path('/projects/?/custom_field_settings', $projectGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomFieldSetting>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsettingsforportfolio
     */
    public function getForPortfolio(string $portfolioGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomFieldSetting::class, $this->path('/portfolios/?/custom_field_settings', $portfolioGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, CustomFieldSetting>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsettingsforgoal
     */
    public function getForGoal(string $goalGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(CustomFieldSetting::class, $this->path('/goals/?/custom_field_settings', $goalGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     * @return Collection<int, CustomFieldSetting>
     *
     * @see https://developers.asana.com/reference/getcustomfieldsettingsforteam
     */
    public function getForTeam(string $teamGid, array $fields = []): Collection
    {
        return $this->client->collection(CustomFieldSetting::class, 'GET', $this->path('/teams/?/custom_field_settings', $teamGid), $this->options, fields: $fields);
    }
}
