<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Workspace extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    /** @var Collection<int, string> */
    public Collection $email_domains;

    public ?bool $is_organization;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->email_domains = $this->strings('email_domains');
        $this->is_organization = $this->boolean('is_organization');
    }
}
