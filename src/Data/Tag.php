<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Tag extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $color;

    public ?CarbonImmutable $created_at;

    /** @var Collection<int, User> */
    public Collection $followers;

    public ?string $notes;

    public ?string $permalink_url;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->color = $this->string('color');
        $this->created_at = $this->dateTime('created_at');
        $this->followers = $this->objects('followers', User::class);
        $this->notes = $this->string('notes');
        $this->permalink_url = $this->string('permalink_url');
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
