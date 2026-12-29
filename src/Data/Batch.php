<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Batch extends AsanaData
{
    /** @var array<array-key, mixed> */
    public array $body;

    /** @var array<array-key, mixed> */
    public array $headers;

    public ?int $status_code;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->body = $this->items('body');
        $this->headers = $this->items('headers');
        $this->status_code = $this->integer('status_code');
    }
}
