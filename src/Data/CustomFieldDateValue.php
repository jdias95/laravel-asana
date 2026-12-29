<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class CustomFieldDateValue extends AsanaData
{
    public ?string $date;

    public ?string $date_time;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->date = $this->string('date');
        $this->date_time = $this->string('date_time');
    }
}
