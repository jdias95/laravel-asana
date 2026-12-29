<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class WorkspaceMembership extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $created_at;

    public ?bool $is_active;

    public ?bool $is_admin;

    public ?bool $is_guest;

    public ?bool $is_view_only;

    public ?User $user;

    public ?UserTaskList $user_task_list;

    public ?WorkspaceMembershipVacationDates $vacation_dates;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_at = $this->dateTime('created_at');
        $this->is_active = $this->boolean('is_active');
        $this->is_admin = $this->boolean('is_admin');
        $this->is_guest = $this->boolean('is_guest');
        $this->is_view_only = $this->boolean('is_view_only');
        $this->user = $this->object('user', User::class);
        $this->user_task_list = $this->object('user_task_list', UserTaskList::class);
        $this->vacation_dates = $this->object('vacation_dates', WorkspaceMembershipVacationDates::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
