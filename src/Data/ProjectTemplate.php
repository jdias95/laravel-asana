<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class ProjectTemplate extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $color;

    public ?string $description;

    public ?string $html_description;

    public ?User $owner;

    public ?bool $public;

    /** @var Collection<int, DateVariable> */
    public Collection $requested_dates;

    /** @var Collection<int, TemplateRole> */
    public Collection $requested_roles;

    public ?Team $team;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->color = $this->string('color');
        $this->description = $this->string('description');
        $this->html_description = $this->string('html_description');
        $this->owner = $this->object('owner', User::class);
        $this->public = $this->boolean('public');
        $this->requested_dates = $this->objects('requested_dates', DateVariable::class);
        $this->requested_roles = $this->objects('requested_roles', TemplateRole::class);
        $this->team = $this->object('team', Team::class);
    }
}
