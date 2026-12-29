<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\AsanaData;

final readonly class ProjectPortfolioSetting extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?CarbonImmutable $created_at;

    public ?bool $is_access_control_inherited;

    public ?Portfolio $portfolio;

    public ?Project $project;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->created_at = $this->dateTime('created_at');
        $this->is_access_control_inherited = $this->boolean('is_access_control_inherited');
        $this->portfolio = $this->object('portfolio', Portfolio::class);
        $this->project = $this->object('project', Project::class);
    }
}
