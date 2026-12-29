<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class ProjectMembershipNormal extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $access_level;

    public ?Member $member;

    public ?Project $parent;

    public ?Project $project;

    public ?User $user;

    public ?string $write_access;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->access_level = $this->string('access_level');
        $this->member = $this->object('member', Member::class);
        $this->parent = $this->object('parent', Project::class);
        $this->project = $this->object('project', Project::class);
        $this->user = $this->object('user', User::class);
        $this->write_access = $this->string('write_access');
    }
}
