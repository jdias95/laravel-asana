<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\Budget;
use JDias95\LaravelAsana\Endpoint;

final class Budgets extends Endpoint
{
    /**
     * @param  array{parent: string}  $query
     * @return Collection<int, Budget>
     *
     * @see https://developers.asana.com/reference/getbudgets
     */
    public function getAll(array $query): Collection
    {
        return $this->client->collection(Budget::class, 'GET', '/budgets', $this->options, query: $query);
    }

    /**
     * @param  array{
     *     budget_type?: 'cost'|'time',
     *     estimate?: array{billable_status_filter?: 'billable'|'non_billable'|'any', source?: 'none'|'tasks'|'capacity_plans', enabled?: bool},
     *     actual?: array{billable_status_filter?: 'billable'|'non_billable'|'any'},
     *     total?: array{enabled?: bool, value?: int|float},
     *     parent?: string,
     * }  $data
     *
     * @see https://developers.asana.com/reference/createbudget
     */
    public function create(array $data): Budget
    {
        return $this->client->object(Budget::class, 'POST', '/budgets', $this->options, data: $data);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getbudget
     */
    public function get(string $budgetGid, array $fields = []): Budget
    {
        return $this->client->object(Budget::class, 'GET', $this->path('/budgets/?', $budgetGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     budget_type?: 'cost'|'time',
     *     estimate?: array{billable_status_filter?: 'billable'|'non_billable'|'any', source?: 'none'|'tasks'|'capacity_plans', enabled?: bool},
     *     actual?: array{billable_status_filter?: 'billable'|'non_billable'|'any'},
     *     total?: array{enabled?: bool, value?: int|float},
     *     parent?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatebudget
     */
    public function update(string $budgetGid, array $data, array $fields = []): Budget
    {
        return $this->client->object(Budget::class, 'PUT', $this->path('/budgets/?', $budgetGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletebudget
     */
    public function delete(string $budgetGid): void
    {
        $this->client->send('DELETE', $this->path('/budgets/?', $budgetGid), $this->options);
    }
}
