<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class TeamMembership extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?bool $is_admin;

    public ?bool $is_guest;

    public ?bool $is_limited_access;

    public ?Team $team;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->is_admin = $this->boolean('is_admin');
        $this->is_guest = $this->boolean('is_guest');
        $this->is_limited_access = $this->boolean('is_limited_access');
        $this->team = $this->object('team', Team::class);
        $this->user = $this->object('user', User::class);
    }
}
