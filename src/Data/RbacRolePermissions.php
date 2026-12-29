<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class RbacRolePermissions extends AsanaData
{
    public ?string $allowed_guest_invites;

    public ?bool $assign_roles;

    public ?bool $create_and_edit_ai_automations;

    public ?bool $create_and_edit_ai_teammates;

    public ?bool $create_app_authorization;

    public ?bool $create_global_custom_fields;

    public ?bool $create_goal;

    public ?bool $create_pat_authorization;

    public ?bool $create_portfolio;

    public ?bool $create_project;

    public ?bool $create_read_only_link;

    public ?bool $create_team;

    public ?bool $download_mobile_attachments;

    public ?bool $export_project_data;

    public ?bool $import_data;

    public ?bool $manage_roles;

    public ?bool $proactive_ai;

    public ?string $project_deletion_policy;

    public ?bool $share_goal_with_domain;

    public ?bool $share_portfolios_with_org;

    public ?bool $share_teams_with_org;

    public ?bool $standard_ai;

    public ?string $task_deletion_policy;

    public ?string $team_deletion_policy;

    public ?bool $upload_attachments;

    public ?bool $view_public_teams;

    public ?bool $view_shared_with_org_portfolios;

    public ?bool $view_shared_with_org_projects;

    public ?bool $view_shared_with_org_tasks;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->allowed_guest_invites = $this->string('allowed_guest_invites');
        $this->assign_roles = $this->boolean('assign_roles');
        $this->create_and_edit_ai_automations = $this->boolean('create_and_edit_ai_automations');
        $this->create_and_edit_ai_teammates = $this->boolean('create_and_edit_ai_teammates');
        $this->create_app_authorization = $this->boolean('create_app_authorization');
        $this->create_global_custom_fields = $this->boolean('create_global_custom_fields');
        $this->create_goal = $this->boolean('create_goal');
        $this->create_pat_authorization = $this->boolean('create_pat_authorization');
        $this->create_portfolio = $this->boolean('create_portfolio');
        $this->create_project = $this->boolean('create_project');
        $this->create_read_only_link = $this->boolean('create_read_only_link');
        $this->create_team = $this->boolean('create_team');
        $this->download_mobile_attachments = $this->boolean('download_mobile_attachments');
        $this->export_project_data = $this->boolean('export_project_data');
        $this->import_data = $this->boolean('import_data');
        $this->manage_roles = $this->boolean('manage_roles');
        $this->proactive_ai = $this->boolean('proactive_ai');
        $this->project_deletion_policy = $this->string('project_deletion_policy');
        $this->share_goal_with_domain = $this->boolean('share_goal_with_domain');
        $this->share_portfolios_with_org = $this->boolean('share_portfolios_with_org');
        $this->share_teams_with_org = $this->boolean('share_teams_with_org');
        $this->standard_ai = $this->boolean('standard_ai');
        $this->task_deletion_policy = $this->string('task_deletion_policy');
        $this->team_deletion_policy = $this->string('team_deletion_policy');
        $this->upload_attachments = $this->boolean('upload_attachments');
        $this->view_public_teams = $this->boolean('view_public_teams');
        $this->view_shared_with_org_portfolios = $this->boolean('view_shared_with_org_portfolios');
        $this->view_shared_with_org_projects = $this->boolean('view_shared_with_org_projects');
        $this->view_shared_with_org_tasks = $this->boolean('view_shared_with_org_tasks');
    }
}
