<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Webhook extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?bool $active;

    public ?CarbonImmutable $created_at;

    public ?int $delivery_retry_count;

    public ?CarbonImmutable $failure_deletion_timestamp;

    /** @var Collection<int, WebhookFilter> */
    public Collection $filters;

    public ?CarbonImmutable $last_failure_at;

    public ?string $last_failure_content;

    public ?CarbonImmutable $last_success_at;

    public ?CarbonImmutable $next_attempt_after;

    public ?Reference $resource;

    public ?string $target;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->active = $this->boolean('active');
        $this->created_at = $this->dateTime('created_at');
        $this->delivery_retry_count = $this->integer('delivery_retry_count');
        $this->failure_deletion_timestamp = $this->dateTime('failure_deletion_timestamp');
        $this->filters = $this->objects('filters', WebhookFilter::class);
        $this->last_failure_at = $this->dateTime('last_failure_at');
        $this->last_failure_content = $this->string('last_failure_content');
        $this->last_success_at = $this->dateTime('last_success_at');
        $this->next_attempt_after = $this->dateTime('next_attempt_after');
        $this->resource = $this->object('resource', Reference::class);
        $this->target = $this->string('target');
    }
}
