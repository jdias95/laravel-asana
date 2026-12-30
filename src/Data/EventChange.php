<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;

final readonly class EventChange extends AsanaData
{
    public ?string $action;

    public mixed $added_value;

    public ?string $field;

    public mixed $new_value;

    public mixed $removed_value;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->action = $this->string('action');
        $this->added_value = $this->raw('added_value');
        $this->field = $this->string('field');
        $this->new_value = $this->raw('new_value');
        $this->removed_value = $this->raw('removed_value');
    }
}
