<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Allocation extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?User $assignee;

    public ?User $created_by;

    public ?AllocationEffort $effort;

    public ?string $end_date;

    public ?Project $parent;

    public ?string $resource_subtype;

    public ?string $start_date;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->assignee = $this->object('assignee', User::class);
        $this->created_by = $this->object('created_by', User::class);
        $this->effort = $this->object('effort', AllocationEffort::class);
        $this->end_date = $this->string('end_date');
        $this->parent = $this->object('parent', Project::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->start_date = $this->string('start_date');
    }
}
