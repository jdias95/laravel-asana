<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\ProjectPortfolioSetting;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

final class ProjectPortfolioSettings extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getprojectportfoliosetting
     */
    public function get(string $projectPortfolioSettingGid, array $fields = []): ProjectPortfolioSetting
    {
        return $this->client->object(ProjectPortfolioSetting::class, 'GET', $this->path('/project_portfolio_settings/?', $projectPortfolioSettingGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{is_access_control_inherited?: bool}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updateprojectportfoliosetting
     */
    public function update(string $projectPortfolioSettingGid, array $data, array $fields = []): ProjectPortfolioSetting
    {
        return $this->client->object(ProjectPortfolioSetting::class, 'PUT', $this->path('/project_portfolio_settings/?', $projectPortfolioSettingGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectPortfolioSetting>
     *
     * @see https://developers.asana.com/reference/getprojectportfoliosettingsforproject
     */
    public function getForProject(string $projectGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectPortfolioSetting::class, $this->path('/projects/?/project_portfolio_settings', $projectGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, ProjectPortfolioSetting>
     *
     * @see https://developers.asana.com/reference/getprojectportfoliosettingsforportfolio
     */
    public function getForPortfolio(string $portfolioGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(ProjectPortfolioSetting::class, $this->path('/portfolios/?/project_portfolio_settings', $portfolioGid), $this->options, query: $query, fields: $fields);
    }
}
