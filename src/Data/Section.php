<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Section extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?CarbonImmutable $created_at;

    public ?Project $project;

    /** @var Collection<int, Project> */
    public Collection $projects;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->created_at = $this->dateTime('created_at');
        $this->project = $this->object('project', Project::class);
        $this->projects = $this->objects('projects', Project::class);
    }
}
