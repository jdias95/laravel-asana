<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class DateVariable extends AsanaData
{
    public string $gid;

    public ?string $name;

    public ?string $description;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->name = $this->string('name');
        $this->description = $this->string('description');
    }
}
