<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class MarkNotifications extends AsanaData
{
    /** @var Collection<int, string> */
    public Collection $failed_gids;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->failed_gids = $this->strings('failed_gids');
    }
}
