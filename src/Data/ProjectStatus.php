<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class ProjectStatus extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?User $author;

    public ?string $color;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?string $html_text;

    public ?CarbonImmutable $modified_at;

    public ?string $text;

    public ?string $title;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->author = $this->object('author', User::class);
        $this->color = $this->string('color');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->html_text = $this->string('html_text');
        $this->modified_at = $this->dateTime('modified_at');
        $this->text = $this->string('text');
        $this->title = $this->string('title');
    }
}
