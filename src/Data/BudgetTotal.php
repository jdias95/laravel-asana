<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class BudgetTotal extends AsanaData
{
    public ?bool $enabled;

    public ?string $units;

    public int|float|null $value;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->enabled = $this->boolean('enabled');
        $this->units = $this->string('units');
        $this->value = $this->number('value');
    }
}
