<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class EffectiveTaskMembership extends AsanaData
{
    public ?bool $is_inherited;

    public ?Project $project;

    public ?Section $section;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->is_inherited = $this->boolean('is_inherited');
        $this->project = $this->object('project', Project::class);
        $this->section = $this->object('section', Section::class);
    }
}
