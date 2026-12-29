<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AuditLogEventDetails extends AsanaData
{
    /** @var array<array-key, mixed> */
    public array $group;

    public ?string $new_value;

    public ?string $old_value;

    public ?string $saml_response;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->group = $this->items('group');
        $this->new_value = $this->string('new_value');
        $this->old_value = $this->string('old_value');
        $this->saml_response = $this->string('saml_response');
    }
}
