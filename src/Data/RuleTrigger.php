<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class RuleTrigger extends AsanaData
{
    public ?string $message;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->message = $this->string('message');
    }
}
