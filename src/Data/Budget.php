<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Budget extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?BudgetActual $actual;

    public ?string $budget_type;

    public ?BudgetEstimate $estimate;

    public ?Project $parent;

    public ?BudgetTotal $total;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->actual = $this->object('actual', BudgetActual::class);
        $this->budget_type = $this->string('budget_type');
        $this->estimate = $this->object('estimate', BudgetEstimate::class);
        $this->parent = $this->object('parent', Project::class);
        $this->total = $this->object('total', BudgetTotal::class);
    }
}
