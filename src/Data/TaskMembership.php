<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class TaskMembership extends AsanaData
{
    public ?Project $project;

    public ?Section $section;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->project = $this->object('project', Project::class);
        $this->section = $this->object('section', Section::class);
    }
}
