<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class ProjectBrief extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $html_text;

    public ?string $permalink_url;

    public ?Project $project;

    public ?string $text;

    public ?string $title;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->html_text = $this->string('html_text');
        $this->permalink_url = $this->string('permalink_url');
        $this->project = $this->object('project', Project::class);
        $this->text = $this->string('text');
        $this->title = $this->string('title');
    }
}
