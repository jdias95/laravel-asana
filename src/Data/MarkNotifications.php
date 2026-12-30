<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Data;

use Asana\AsanaData;
use Illuminate\Support\Collection;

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
