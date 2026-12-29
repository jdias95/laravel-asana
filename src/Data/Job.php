<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Job extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?JobDatesRollupProgress $dates_rollup_progress;

    public ?GraphExport $new_graph_export;

    public ?Portfolio $new_portfolio;

    public ?Project $new_project;

    public ?ProjectTemplate $new_project_template;

    public ?ResourceExport $new_resource_export;

    public ?Task $new_task;

    public ?string $resource_subtype;

    public ?string $status;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->dates_rollup_progress = $this->object('dates_rollup_progress', JobDatesRollupProgress::class);
        $this->new_graph_export = $this->object('new_graph_export', GraphExport::class);
        $this->new_portfolio = $this->object('new_portfolio', Portfolio::class);
        $this->new_project = $this->object('new_project', Project::class);
        $this->new_project_template = $this->object('new_project_template', ProjectTemplate::class);
        $this->new_resource_export = $this->object('new_resource_export', ResourceExport::class);
        $this->new_task = $this->object('new_task', Task::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->status = $this->string('status');
    }
}
