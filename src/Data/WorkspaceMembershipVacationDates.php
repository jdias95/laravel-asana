<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class WorkspaceMembershipVacationDates extends AsanaData
{
    public ?string $end_on;

    public ?string $start_on;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->end_on = $this->string('end_on');
        $this->start_on = $this->string('start_on');
    }
}
