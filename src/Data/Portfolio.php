<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Portfolio extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?bool $archived;

    public ?string $color;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?StatusUpdate $current_status_update;

    /** @var Collection<int, CustomFieldSetting> */
    public Collection $custom_field_settings;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?CustomType $custom_type;

    public ?string $default_access_level;

    public ?string $due_on;

    /** @var Collection<int, User> */
    public Collection $members;

    public ?User $owner;

    public ?string $permalink_url;

    public ?string $privacy_setting;

    /** @var Collection<int, ProjectTemplate> */
    public Collection $project_templates;

    public ?bool $public;

    public ?string $resource_subtype;

    public ?string $start_on;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->archived = $this->boolean('archived');
        $this->color = $this->string('color');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->current_status_update = $this->object('current_status_update', StatusUpdate::class);
        $this->custom_field_settings = $this->objects('custom_field_settings', CustomFieldSetting::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->custom_type = $this->object('custom_type', CustomType::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->due_on = $this->string('due_on');
        $this->members = $this->objects('members', User::class);
        $this->owner = $this->object('owner', User::class);
        $this->permalink_url = $this->string('permalink_url');
        $this->privacy_setting = $this->string('privacy_setting');
        $this->project_templates = $this->objects('project_templates', ProjectTemplate::class);
        $this->public = $this->boolean('public');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->start_on = $this->string('start_on');
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
