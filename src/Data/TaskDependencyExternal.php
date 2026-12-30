<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class TaskDependencyExternal extends AsanaData
{
    public ?string $gid;

    public ?string $data;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->string('gid');
        $this->data = $this->string('data');
    }
}
