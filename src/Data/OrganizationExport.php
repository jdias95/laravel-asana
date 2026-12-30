<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;
use Carbon\CarbonImmutable;

final readonly class OrganizationExport extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $created_at;

    public ?string $download_url;

    public ?Workspace $organization;

    public ?string $state;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_at = $this->dateTime('created_at');
        $this->download_url = $this->string('download_url');
        $this->organization = $this->object('organization', Workspace::class);
        $this->state = $this->string('state');
    }
}
