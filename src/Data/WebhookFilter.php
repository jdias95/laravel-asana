<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class WebhookFilter extends AsanaData
{
    public ?string $resource_type;

    public ?string $action;

    /** @var Collection<int, string> */
    public Collection $fields;

    public ?string $resource_subtype;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->resource_type = $this->string('resource_type');
        $this->action = $this->string('action');
        $this->fields = $this->strings('fields');
        $this->resource_subtype = $this->string('resource_subtype');
    }
}
