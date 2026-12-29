<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Table extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?bool $archived;

    public ?CarbonImmutable $created_at;

    /** @var Collection<int, CustomFieldTableSetting> */
    public Collection $custom_field_settings;

    public ?string $default_access_level;

    public ?CarbonImmutable $modified_at;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->archived = $this->boolean('archived');
        $this->created_at = $this->dateTime('created_at');
        $this->custom_field_settings = $this->objects('custom_field_settings', CustomFieldTableSetting::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->modified_at = $this->dateTime('modified_at');
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
