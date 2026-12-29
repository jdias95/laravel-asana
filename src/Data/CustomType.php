<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class CustomType extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $asana_created_type_identifier;

    /** @var Collection<int, CustomTypeStatusOption> */
    public Collection $status_options;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->asana_created_type_identifier = $this->string('asana_created_type_identifier');
        $this->status_options = $this->objects('status_options', CustomTypeStatusOption::class);
    }
}
