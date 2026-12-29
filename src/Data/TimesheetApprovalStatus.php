<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class TimesheetApprovalStatus extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $approval_status;

    public ?CarbonImmutable $created_at;

    public ?string $end_date;

    public ?string $start_date;

    public ?User $user;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->approval_status = $this->string('approval_status');
        $this->created_at = $this->dateTime('created_at');
        $this->end_date = $this->string('end_date');
        $this->start_date = $this->string('start_date');
        $this->user = $this->object('user', User::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
