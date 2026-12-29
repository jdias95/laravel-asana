<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class RbacRole extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $base_role_type;

    public ?CarbonImmutable $creation_time;

    public ?string $description;

    public ?bool $is_standard_role;

    public ?CarbonImmutable $modified_at;

    public ?RbacRolePermissions $permissions;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->base_role_type = $this->string('base_role_type');
        $this->creation_time = $this->dateTime('creation_time');
        $this->description = $this->string('description');
        $this->is_standard_role = $this->boolean('is_standard_role');
        $this->modified_at = $this->dateTime('modified_at');
        $this->permissions = $this->object('permissions', RbacRolePermissions::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
