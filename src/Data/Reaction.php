<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Reaction extends AsanaData
{
    public string $gid;

    public ?string $emoji;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->emoji = $this->string('emoji');
        $this->user = $this->object('user', User::class);
    }
}
