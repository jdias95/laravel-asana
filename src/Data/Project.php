<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Project extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?bool $archived;

    public ?string $color;

    public ?bool $completed;

    public ?CarbonImmutable $completed_at;

    public ?User $completed_by;

    public ?CarbonImmutable $created_at;

    public ?ProjectTemplate $created_from_template;

    public ?ProjectStatus $current_status;

    public ?StatusUpdate $current_status_update;

    /** @var Collection<int, CustomFieldSetting> */
    public Collection $custom_field_settings;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?CustomType $custom_type;

    public ?string $default_access_level;

    public ?string $default_view;

    public ?string $due_date;

    public ?string $due_on;

    /** @var Collection<int, User> */
    public Collection $followers;

    public ?string $html_notes;

    public ?string $icon;

    /** @var Collection<int, User> */
    public Collection $members;

    public ?string $minimum_access_level_for_customization;

    public ?string $minimum_access_level_for_sharing;

    public ?CarbonImmutable $modified_at;

    public ?string $notes;

    public ?User $owner;

    public ?string $permalink_url;

    public ?string $privacy_setting;

    public ?ProjectBrief $project_brief;

    public ?bool $public;

    public ?string $resource_subtype;

    public ?string $start_on;

    public ?Team $team;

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
        $this->completed = $this->boolean('completed');
        $this->completed_at = $this->dateTime('completed_at');
        $this->completed_by = $this->object('completed_by', User::class);
        $this->created_at = $this->dateTime('created_at');
        $this->created_from_template = $this->object('created_from_template', ProjectTemplate::class);
        $this->current_status = $this->object('current_status', ProjectStatus::class);
        $this->current_status_update = $this->object('current_status_update', StatusUpdate::class);
        $this->custom_field_settings = $this->objects('custom_field_settings', CustomFieldSetting::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->custom_type = $this->object('custom_type', CustomType::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->default_view = $this->string('default_view');
        $this->due_date = $this->string('due_date');
        $this->due_on = $this->string('due_on');
        $this->followers = $this->objects('followers', User::class);
        $this->html_notes = $this->string('html_notes');
        $this->icon = $this->string('icon');
        $this->members = $this->objects('members', User::class);
        $this->minimum_access_level_for_customization = $this->string('minimum_access_level_for_customization');
        $this->minimum_access_level_for_sharing = $this->string('minimum_access_level_for_sharing');
        $this->modified_at = $this->dateTime('modified_at');
        $this->notes = $this->string('notes');
        $this->owner = $this->object('owner', User::class);
        $this->permalink_url = $this->string('permalink_url');
        $this->privacy_setting = $this->string('privacy_setting');
        $this->project_brief = $this->object('project_brief', ProjectBrief::class);
        $this->public = $this->boolean('public');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->start_on = $this->string('start_on');
        $this->team = $this->object('team', Team::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
