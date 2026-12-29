<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Team extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    /** @var Collection<int, CustomFieldSetting> */
    public Collection $custom_field_settings;

    public ?string $description;

    public ?string $edit_team_name_or_description_access_level;

    public ?string $edit_team_visibility_or_trash_team_access_level;

    public ?bool $endorsed;

    public ?string $guest_invite_management_access_level;

    public ?string $html_description;

    public ?string $join_request_management_access_level;

    public ?string $member_invite_management_access_level;

    public ?Workspace $organization;

    public ?string $permalink_url;

    public ?string $team_content_management_access_level;

    public ?string $team_member_removal_access_level;

    public ?string $visibility;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->custom_field_settings = $this->objects('custom_field_settings', CustomFieldSetting::class);
        $this->description = $this->string('description');
        $this->edit_team_name_or_description_access_level = $this->string('edit_team_name_or_description_access_level');
        $this->edit_team_visibility_or_trash_team_access_level = $this->string('edit_team_visibility_or_trash_team_access_level');
        $this->endorsed = $this->boolean('endorsed');
        $this->guest_invite_management_access_level = $this->string('guest_invite_management_access_level');
        $this->html_description = $this->string('html_description');
        $this->join_request_management_access_level = $this->string('join_request_management_access_level');
        $this->member_invite_management_access_level = $this->string('member_invite_management_access_level');
        $this->organization = $this->object('organization', Workspace::class);
        $this->permalink_url = $this->string('permalink_url');
        $this->team_content_management_access_level = $this->string('team_content_management_access_level');
        $this->team_member_removal_access_level = $this->string('team_member_removal_access_level');
        $this->visibility = $this->string('visibility');
    }
}
