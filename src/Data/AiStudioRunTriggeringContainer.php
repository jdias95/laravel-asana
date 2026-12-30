<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class AiStudioRunTriggeringContainer extends AsanaData
{
    public ?string $gid;

    public ?string $resource_type;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->string('gid');
        $this->resource_type = $this->string('resource_type');
    }
}
