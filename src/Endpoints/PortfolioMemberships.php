<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\DeprecatedPortfolioMembership;
use JDias95\LaravelAsana\Endpoint;

final class PortfolioMemberships extends Endpoint
{
    /**
     * @param  array{
     *     portfolio?: string,
     *     workspace?: string,
     *     user?: string,
     *     limit?: int,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, DeprecatedPortfolioMembership>
     *
     * @see https://developers.asana.com/reference/getportfoliomemberships
     */
    public function getAll(array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(DeprecatedPortfolioMembership::class, '/portfolio_memberships', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getportfoliomembership
     */
    public function get(string $portfolioMembershipGid, array $fields = []): DeprecatedPortfolioMembership
    {
        return $this->client->object(DeprecatedPortfolioMembership::class, 'GET', $this->path('/portfolio_memberships/?', $portfolioMembershipGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{user?: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, DeprecatedPortfolioMembership>
     *
     * @see https://developers.asana.com/reference/getportfoliomembershipsforportfolio
     */
    public function getForPortfolio(string $portfolioGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(DeprecatedPortfolioMembership::class, $this->path('/portfolios/?/portfolio_memberships', $portfolioGid), $this->options, query: $query, fields: $fields);
    }
}
