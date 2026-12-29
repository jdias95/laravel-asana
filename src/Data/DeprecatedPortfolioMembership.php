<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class DeprecatedPortfolioMembership extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $access_level;

    public ?Portfolio $portfolio;

    public ?User $user;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->access_level = $this->string('access_level');
        $this->portfolio = $this->object('portfolio', Portfolio::class);
        $this->user = $this->object('user', User::class);
    }
}
