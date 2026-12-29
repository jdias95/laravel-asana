<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class GoalRelationship extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public int|float|null $contribution_weight;

    public ?string $resource_subtype;

    public ?Goal $supported_goal;

    public ?Project $supporting_resource;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->contribution_weight = $this->number('contribution_weight');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->supported_goal = $this->object('supported_goal', Goal::class);
        $this->supporting_resource = $this->object('supporting_resource', Project::class);
    }
}
