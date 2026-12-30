<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;
use Carbon\CarbonImmutable;

final readonly class CustomFieldDateValue extends AsanaData
{
    public ?string $date;

    public ?CarbonImmutable $date_time;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->date = $this->string('date');
        $this->date_time = $this->dateTime('date_time');
    }
}
