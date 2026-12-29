<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class JobDatesRollupProgress extends AsanaData
{
    public ?int $total_tasks;

    public ?int $updated_tasks;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->total_tasks = $this->integer('total_tasks');
        $this->updated_tasks = $this->integer('updated_tasks');
    }
}
