<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class BudgetEstimate extends AsanaData
{
    public ?string $billable_status_filter;

    public ?bool $enabled;

    public ?string $source;

    public ?string $units;

    public int|float|null $value;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->billable_status_filter = $this->string('billable_status_filter');
        $this->enabled = $this->boolean('enabled');
        $this->source = $this->string('source');
        $this->units = $this->string('units');
        $this->value = $this->number('value');
    }
}
