<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class User extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?string $email;

    public ?UserPhoto $photo;

    /** @var Collection<int, Workspace> */
    public Collection $workspaces;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->email = $this->string('email');
        $this->photo = $this->object('photo', UserPhoto::class);
        $this->workspaces = $this->objects('workspaces', Workspace::class);
    }
}
