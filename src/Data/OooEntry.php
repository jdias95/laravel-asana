<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class OooEntry extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?User $created_by;

    public ?string $end_date;

    public ?string $start_date;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_by = $this->object('created_by', User::class);
        $this->end_date = $this->string('end_date');
        $this->start_date = $this->string('start_date');
        $this->user = $this->object('user', User::class);
    }
}
