<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class BudgetActual extends AsanaData
{
    public ?string $billable_status_filter;

    public ?string $units;

    public int|float|null $value;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->billable_status_filter = $this->string('billable_status_filter');
        $this->units = $this->string('units');
        $this->value = $this->number('value');
    }
}
