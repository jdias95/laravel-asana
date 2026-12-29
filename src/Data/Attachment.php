<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class Attachment extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?bool $connected_to_app;

    public ?CarbonImmutable $created_at;

    public ?string $download_url;

    public ?string $host;

    public ?Task $parent;

    public ?string $permanent_url;

    public ?string $resource_subtype;

    public ?int $size;

    public ?string $view_url;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->connected_to_app = $this->boolean('connected_to_app');
        $this->created_at = $this->dateTime('created_at');
        $this->download_url = $this->string('download_url');
        $this->host = $this->string('host');
        $this->parent = $this->object('parent', Task::class);
        $this->permanent_url = $this->string('permanent_url');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->size = $this->integer('size');
        $this->view_url = $this->string('view_url');
    }
}
