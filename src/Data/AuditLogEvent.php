<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class AuditLogEvent extends AsanaData
{
    public string $gid;

    public ?AuditLogEventActor $actor;

    public ?AuditLogEventContext $context;

    public ?CarbonImmutable $created_at;

    public ?AuditLogEventDetails $details;

    public ?string $event_category;

    public ?string $event_type;

    public ?AuditLogEventResource $resource;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->actor = $this->object('actor', AuditLogEventActor::class);
        $this->context = $this->object('context', AuditLogEventContext::class);
        $this->created_at = $this->dateTime('created_at');
        $this->details = $this->object('details', AuditLogEventDetails::class);
        $this->event_category = $this->string('event_category');
        $this->event_type = $this->string('event_type');
        $this->resource = $this->object('resource', AuditLogEventResource::class);
    }
}
