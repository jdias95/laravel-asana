<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class Event extends AsanaData
{
    public ?string $action;

    public ?EventChange $change;

    public ?CarbonImmutable $created_at;

    public ?Reference $parent;

    public ?Reference $resource;

    public ?string $type;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->action = $this->string('action');
        $this->change = $this->object('change', EventChange::class);
        $this->created_at = $this->dateTime('created_at');
        $this->parent = $this->object('parent', Reference::class);
        $this->resource = $this->object('resource', Reference::class);
        $this->type = $this->string('type');
        $this->user = $this->object('user', User::class);
    }
}
