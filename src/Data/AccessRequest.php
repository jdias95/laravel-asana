<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AccessRequest extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $approval_status;

    public ?string $message;

    public ?User $requester;

    public ?AccessRequestTargetId $target;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->approval_status = $this->string('approval_status');
        $this->message = $this->string('message');
        $this->requester = $this->object('requester', User::class);
        $this->target = $this->object('target', AccessRequestTargetId::class);
    }
}
