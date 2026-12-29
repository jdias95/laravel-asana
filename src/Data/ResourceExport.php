<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class ResourceExport extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $completed_at;

    public ?CarbonImmutable $created_at;

    public ?string $download_url;

    public ?ResourceExport $new_resource_export;

    public ?string $resource_subtype;

    public ?string $status;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->completed_at = $this->dateTime('completed_at');
        $this->created_at = $this->dateTime('created_at');
        $this->download_url = $this->string('download_url');
        $this->new_resource_export = $this->object('new_resource_export', ResourceExport::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->status = $this->string('status');
    }
}
