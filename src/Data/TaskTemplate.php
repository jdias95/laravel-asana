<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class TaskTemplate extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?Project $project;

    public ?TaskTemplateRecipe $template;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->project = $this->object('project', Project::class);
        $this->template = $this->object('template', TaskTemplateRecipe::class);
    }
}
