<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class TimePeriod extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $display_name;

    public ?string $end_on;

    public ?TimePeriod $parent;

    public ?string $period;

    public ?string $start_on;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->display_name = $this->string('display_name');
        $this->end_on = $this->string('end_on');
        $this->parent = $this->object('parent', TimePeriod::class);
        $this->period = $this->string('period');
        $this->start_on = $this->string('start_on');
    }
}
