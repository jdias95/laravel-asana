<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class RateOrPlaceholder extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?User $created_by;

    public ?string $currency_code;

    public ?Project $parent;

    public int|float|null $rate;

    public ?User $resource;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_by = $this->object('created_by', User::class);
        $this->currency_code = $this->string('currency_code');
        $this->parent = $this->object('parent', Project::class);
        $this->rate = $this->number('rate');
        $this->resource = $this->object('resource', User::class);
    }
}
