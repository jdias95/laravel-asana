<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Goal extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?StatusUpdate $current_status_update;

    /** @var Collection<int, CustomFieldSetting> */
    public Collection $custom_field_settings;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?string $default_access_level;

    public ?string $due_on;

    /** @var Collection<int, User> */
    public Collection $followers;

    public ?string $html_notes;

    public ?bool $is_workspace_level;

    public ?bool $liked;

    /** @var Collection<int, Like> */
    public Collection $likes;

    public ?GoalMetric $metric;

    public ?string $notes;

    public ?int $num_likes;

    public ?User $owner;

    public ?string $privacy_setting;

    public ?string $start_on;

    public ?string $status;

    public ?Team $team;

    public ?TimePeriod $time_period;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->current_status_update = $this->object('current_status_update', StatusUpdate::class);
        $this->custom_field_settings = $this->objects('custom_field_settings', CustomFieldSetting::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->due_on = $this->string('due_on');
        $this->followers = $this->objects('followers', User::class);
        $this->html_notes = $this->string('html_notes');
        $this->is_workspace_level = $this->boolean('is_workspace_level');
        $this->liked = $this->boolean('liked');
        $this->likes = $this->objects('likes', Like::class);
        $this->metric = $this->object('metric', GoalMetric::class);
        $this->notes = $this->string('notes');
        $this->num_likes = $this->integer('num_likes');
        $this->owner = $this->object('owner', User::class);
        $this->privacy_setting = $this->string('privacy_setting');
        $this->start_on = $this->string('start_on');
        $this->status = $this->string('status');
        $this->team = $this->object('team', Team::class);
        $this->time_period = $this->object('time_period', TimePeriod::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
