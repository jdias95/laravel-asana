<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class TimeTrackingEntry extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $approval_status;

    public ?User $assignee;

    public ?Project $attributable_to;

    public ?string $billable_status;

    /** @var Collection<int, TimeTrackingCategory> */
    public Collection $categories;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?string $description;

    public ?int $duration_minutes;

    public ?string $entered_on;

    public ?Task $task;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->approval_status = $this->string('approval_status');
        $this->assignee = $this->object('assignee', User::class);
        $this->attributable_to = $this->object('attributable_to', Project::class);
        $this->billable_status = $this->string('billable_status');
        $this->categories = $this->objects('categories', TimeTrackingCategory::class);
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->description = $this->string('description');
        $this->duration_minutes = $this->integer('duration_minutes');
        $this->entered_on = $this->string('entered_on');
        $this->task = $this->object('task', Task::class);
    }
}
