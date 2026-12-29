<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class CustomFieldSetting extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CustomField $custom_field;

    public ?bool $is_important;

    public ?Project $parent;

    public ?Project $project;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->custom_field = $this->object('custom_field', CustomField::class);
        $this->is_important = $this->boolean('is_important');
        $this->parent = $this->object('parent', Project::class);
        $this->project = $this->object('project', Project::class);
    }
}
