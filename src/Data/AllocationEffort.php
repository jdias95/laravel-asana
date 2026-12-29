<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AllocationEffort extends AsanaData
{
    public ?string $type;

    public int|float|null $value;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->type = $this->string('type');
        $this->value = $this->number('value');
    }
}
