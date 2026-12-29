<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class StoryResponseDates extends AsanaData
{
    public ?CarbonImmutable $due_at;

    public ?string $due_on;

    public ?string $start_on;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->due_at = $this->dateTime('due_at');
        $this->due_on = $this->string('due_on');
        $this->start_on = $this->string('start_on');
    }
}
