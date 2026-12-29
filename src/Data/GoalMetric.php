<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class GoalMetric extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $currency_code;

    public ?string $current_display_value;

    public int|float|null $current_number_value;

    public int|float|null $initial_number_value;

    public ?bool $is_custom_weight;

    public ?int $precision;

    public ?string $progress_source;

    public ?string $resource_subtype;

    public int|float|null $target_number_value;

    public ?string $unit;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->currency_code = $this->string('currency_code');
        $this->current_display_value = $this->string('current_display_value');
        $this->current_number_value = $this->number('current_number_value');
        $this->initial_number_value = $this->number('initial_number_value');
        $this->is_custom_weight = $this->boolean('is_custom_weight');
        $this->precision = $this->integer('precision');
        $this->progress_source = $this->string('progress_source');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->target_number_value = $this->number('target_number_value');
        $this->unit = $this->string('unit');
    }
}
