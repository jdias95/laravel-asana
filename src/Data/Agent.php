<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Agent extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $behavior_guidance;

    public ?string $description;

    public ?AgentPhoto $photo;

    public ?string $resource_subtype;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->behavior_guidance = $this->string('behavior_guidance');
        $this->description = $this->string('description');
        $this->photo = $this->object('photo', AgentPhoto::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
