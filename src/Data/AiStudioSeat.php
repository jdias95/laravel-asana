<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class AiStudioSeat extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $assigned_at;

    public ?User $assigned_by;

    public ?string $license;

    public ?CarbonImmutable $revoked_at;

    public ?string $state;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->assigned_at = $this->dateTime('assigned_at');
        $this->assigned_by = $this->object('assigned_by', User::class);
        $this->license = $this->string('license');
        $this->revoked_at = $this->dateTime('revoked_at');
        $this->state = $this->string('state');
        $this->user = $this->object('user', User::class);
    }
}
