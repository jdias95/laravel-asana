<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Membership extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $access_level;

    public ?Goal $goal;

    public ?bool $is_commenter;

    public ?bool $is_editor;

    public ?Member $member;

    public ?Reference $parent;

    public ?string $resource_subtype;

    public ?string $role;

    public ?User $user;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->access_level = $this->string('access_level');
        $this->goal = $this->object('goal', Goal::class);
        $this->is_commenter = $this->boolean('is_commenter');
        $this->is_editor = $this->boolean('is_editor');
        $this->member = $this->object('member', Member::class);
        $this->parent = $this->object('parent', Reference::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->role = $this->string('role');
        $this->user = $this->object('user', User::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
