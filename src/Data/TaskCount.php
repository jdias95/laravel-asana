<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class TaskCount extends AsanaData
{
    public ?int $num_completed_milestones;

    public ?int $num_completed_tasks;

    public ?int $num_incomplete_milestones;

    public ?int $num_incomplete_tasks;

    public ?int $num_milestones;

    public ?int $num_tasks;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->num_completed_milestones = $this->integer('num_completed_milestones');
        $this->num_completed_tasks = $this->integer('num_completed_tasks');
        $this->num_incomplete_milestones = $this->integer('num_incomplete_milestones');
        $this->num_incomplete_tasks = $this->integer('num_incomplete_tasks');
        $this->num_milestones = $this->integer('num_milestones');
        $this->num_tasks = $this->integer('num_tasks');
    }
}
