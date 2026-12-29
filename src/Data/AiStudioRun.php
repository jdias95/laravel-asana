<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class AiStudioRun extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?AiStudioRunAutomation $automation;

    public ?string $credit_source;

    public int|float|null $credits_used;

    public ?AiStudioRunDivision $division;

    public ?string $model;

    public ?AiStudioRunRule $rule;

    public ?User $rule_owner;

    public ?CarbonImmutable $run_completed_at;

    public ?CarbonImmutable $run_started_at;

    public ?string $status;

    public ?User $triggered_by;

    public ?AiStudioRunTriggeringContainer $triggering_container;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->automation = $this->object('automation', AiStudioRunAutomation::class);
        $this->credit_source = $this->string('credit_source');
        $this->credits_used = $this->number('credits_used');
        $this->division = $this->object('division', AiStudioRunDivision::class);
        $this->model = $this->string('model');
        $this->rule = $this->object('rule', AiStudioRunRule::class);
        $this->rule_owner = $this->object('rule_owner', User::class);
        $this->run_completed_at = $this->dateTime('run_completed_at');
        $this->run_started_at = $this->dateTime('run_started_at');
        $this->status = $this->string('status');
        $this->triggered_by = $this->object('triggered_by', User::class);
        $this->triggering_container = $this->object('triggering_container', AiStudioRunTriggeringContainer::class);
    }
}
