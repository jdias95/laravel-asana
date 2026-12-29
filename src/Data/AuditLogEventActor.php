<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AuditLogEventActor extends AsanaData
{
    public string $gid;

    public ?string $name;

    public ?string $actor_type;

    public ?string $email;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->name = $this->string('name');
        $this->actor_type = $this->string('actor_type');
        $this->email = $this->string('email');
    }
}
