<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Notification extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $created_at;

    public ?Reference $created_by;

    public ?bool $is_read;

    public ?string $priority_classification;

    public ?Story $story;

    public ?string $story_resource_subtype;

    /** @var Collection<int, Reference> */
    public Collection $work_objects;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', Reference::class);
        $this->is_read = $this->boolean('is_read');
        $this->priority_classification = $this->string('priority_classification');
        $this->story = $this->object('story', Story::class);
        $this->story_resource_subtype = $this->string('story_resource_subtype');
        $this->work_objects = $this->objects('work_objects', Reference::class);
    }
}
