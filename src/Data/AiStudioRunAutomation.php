<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AiStudioRunAutomation extends AsanaData
{
    public ?string $gid;

    public ?string $resource_type;

    public ?string $name;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->string('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
    }
}
