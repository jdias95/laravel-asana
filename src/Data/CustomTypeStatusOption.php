<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class CustomTypeStatusOption extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $color;

    public ?string $completion_state;

    public ?bool $enabled;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->color = $this->string('color');
        $this->completion_state = $this->string('completion_state');
        $this->enabled = $this->boolean('enabled');
    }
}
