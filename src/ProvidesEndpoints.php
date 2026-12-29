<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana;

use JDias95\LaravelAsana\Endpoints\AccessRequests;
use JDias95\LaravelAsana\Endpoints\Agents;
use JDias95\LaravelAsana\Endpoints\AiStudio;
use JDias95\LaravelAsana\Endpoints\Allocations;
use JDias95\LaravelAsana\Endpoints\Attachments;
use JDias95\LaravelAsana\Endpoints\AuditLog;
use JDias95\LaravelAsana\Endpoints\BatchRequests;
use JDias95\LaravelAsana\Endpoints\Budgets;
use JDias95\LaravelAsana\Endpoints\CustomFields;
use JDias95\LaravelAsana\Endpoints\CustomFieldSettings;
use JDias95\LaravelAsana\Endpoints\CustomTypes;
use JDias95\LaravelAsana\Endpoints\Events;
use JDias95\LaravelAsana\Endpoints\Exports;
use JDias95\LaravelAsana\Endpoints\GoalRelationships;
use JDias95\LaravelAsana\Endpoints\Goals;
use JDias95\LaravelAsana\Endpoints\Jobs;
use JDias95\LaravelAsana\Endpoints\Memberships;
use JDias95\LaravelAsana\Endpoints\Notifications;
use JDias95\LaravelAsana\Endpoints\OooEntries;
use JDias95\LaravelAsana\Endpoints\OrganizationExports;
use JDias95\LaravelAsana\Endpoints\PortfolioMemberships;
use JDias95\LaravelAsana\Endpoints\Portfolios;
use JDias95\LaravelAsana\Endpoints\ProjectBriefs;
use JDias95\LaravelAsana\Endpoints\ProjectMemberships;
use JDias95\LaravelAsana\Endpoints\ProjectPortfolioSettings;
use JDias95\LaravelAsana\Endpoints\Projects;
use JDias95\LaravelAsana\Endpoints\ProjectStatuses;
use JDias95\LaravelAsana\Endpoints\ProjectTemplates;
use JDias95\LaravelAsana\Endpoints\Rates;
use JDias95\LaravelAsana\Endpoints\Reactions;
use JDias95\LaravelAsana\Endpoints\Records;
use JDias95\LaravelAsana\Endpoints\Roles;
use JDias95\LaravelAsana\Endpoints\Rules;
use JDias95\LaravelAsana\Endpoints\Sections;
use JDias95\LaravelAsana\Endpoints\StatusUpdates;
use JDias95\LaravelAsana\Endpoints\Stories;
use JDias95\LaravelAsana\Endpoints\Tables;
use JDias95\LaravelAsana\Endpoints\Tags;
use JDias95\LaravelAsana\Endpoints\Tasks;
use JDias95\LaravelAsana\Endpoints\TaskTemplates;
use JDias95\LaravelAsana\Endpoints\TeamMemberships;
use JDias95\LaravelAsana\Endpoints\Teams;
use JDias95\LaravelAsana\Endpoints\TimePeriods;
use JDias95\LaravelAsana\Endpoints\TimesheetApprovalStatuses;
use JDias95\LaravelAsana\Endpoints\TimeTrackingCategories;
use JDias95\LaravelAsana\Endpoints\TimeTrackingEntries;
use JDias95\LaravelAsana\Endpoints\Typeahead;
use JDias95\LaravelAsana\Endpoints\Users;
use JDias95\LaravelAsana\Endpoints\UserTaskLists;
use JDias95\LaravelAsana\Endpoints\Webhooks;
use JDias95\LaravelAsana\Endpoints\WorkspaceMemberships;
use JDias95\LaravelAsana\Endpoints\Workspaces;

trait ProvidesEndpoints
{
    public function accessRequests(): AccessRequests
    {
        return new AccessRequests($this->client, $this->options);
    }

    public function agents(): Agents
    {
        return new Agents($this->client, $this->options);
    }

    public function aiStudio(): AiStudio
    {
        return new AiStudio($this->client, $this->options);
    }

    public function allocations(): Allocations
    {
        return new Allocations($this->client, $this->options);
    }

    public function attachments(): Attachments
    {
        return new Attachments($this->client, $this->options);
    }

    public function auditLog(): AuditLog
    {
        return new AuditLog($this->client, $this->options);
    }

    public function batch(): BatchRequests
    {
        return new BatchRequests($this->client, $this->options);
    }

    public function budgets(): Budgets
    {
        return new Budgets($this->client, $this->options);
    }

    public function customFieldSettings(): CustomFieldSettings
    {
        return new CustomFieldSettings($this->client, $this->options);
    }

    public function customFields(): CustomFields
    {
        return new CustomFields($this->client, $this->options);
    }

    public function customTypes(): CustomTypes
    {
        return new CustomTypes($this->client, $this->options);
    }

    public function events(): Events
    {
        return new Events($this->client, $this->options);
    }

    public function exports(): Exports
    {
        return new Exports($this->client, $this->options);
    }

    public function goalRelationships(): GoalRelationships
    {
        return new GoalRelationships($this->client, $this->options);
    }

    public function goals(): Goals
    {
        return new Goals($this->client, $this->options);
    }

    public function jobs(): Jobs
    {
        return new Jobs($this->client, $this->options);
    }

    public function memberships(): Memberships
    {
        return new Memberships($this->client, $this->options);
    }

    public function notifications(): Notifications
    {
        return new Notifications($this->client, $this->options);
    }

    public function oooEntries(): OooEntries
    {
        return new OooEntries($this->client, $this->options);
    }

    public function organizationExports(): OrganizationExports
    {
        return new OrganizationExports($this->client, $this->options);
    }

    public function portfolioMemberships(): PortfolioMemberships
    {
        return new PortfolioMemberships($this->client, $this->options);
    }

    public function portfolios(): Portfolios
    {
        return new Portfolios($this->client, $this->options);
    }

    public function projectBriefs(): ProjectBriefs
    {
        return new ProjectBriefs($this->client, $this->options);
    }

    public function projectMemberships(): ProjectMemberships
    {
        return new ProjectMemberships($this->client, $this->options);
    }

    public function projectPortfolioSettings(): ProjectPortfolioSettings
    {
        return new ProjectPortfolioSettings($this->client, $this->options);
    }

    public function projectStatuses(): ProjectStatuses
    {
        return new ProjectStatuses($this->client, $this->options);
    }

    public function projectTemplates(): ProjectTemplates
    {
        return new ProjectTemplates($this->client, $this->options);
    }

    public function projects(): Projects
    {
        return new Projects($this->client, $this->options);
    }

    public function rates(): Rates
    {
        return new Rates($this->client, $this->options);
    }

    public function reactions(): Reactions
    {
        return new Reactions($this->client, $this->options);
    }

    public function records(): Records
    {
        return new Records($this->client, $this->options);
    }

    public function roles(): Roles
    {
        return new Roles($this->client, $this->options);
    }

    public function rules(): Rules
    {
        return new Rules($this->client, $this->options);
    }

    public function sections(): Sections
    {
        return new Sections($this->client, $this->options);
    }

    public function statusUpdates(): StatusUpdates
    {
        return new StatusUpdates($this->client, $this->options);
    }

    public function stories(): Stories
    {
        return new Stories($this->client, $this->options);
    }

    public function tables(): Tables
    {
        return new Tables($this->client, $this->options);
    }

    public function tags(): Tags
    {
        return new Tags($this->client, $this->options);
    }

    public function taskTemplates(): TaskTemplates
    {
        return new TaskTemplates($this->client, $this->options);
    }

    public function tasks(): Tasks
    {
        return new Tasks($this->client, $this->options);
    }

    public function teamMemberships(): TeamMemberships
    {
        return new TeamMemberships($this->client, $this->options);
    }

    public function teams(): Teams
    {
        return new Teams($this->client, $this->options);
    }

    public function timePeriods(): TimePeriods
    {
        return new TimePeriods($this->client, $this->options);
    }

    public function timeTrackingCategories(): TimeTrackingCategories
    {
        return new TimeTrackingCategories($this->client, $this->options);
    }

    public function timeTrackingEntries(): TimeTrackingEntries
    {
        return new TimeTrackingEntries($this->client, $this->options);
    }

    public function timesheetApprovalStatuses(): TimesheetApprovalStatuses
    {
        return new TimesheetApprovalStatuses($this->client, $this->options);
    }

    public function typeahead(): Typeahead
    {
        return new Typeahead($this->client, $this->options);
    }

    public function userTaskLists(): UserTaskLists
    {
        return new UserTaskLists($this->client, $this->options);
    }

    public function users(): Users
    {
        return new Users($this->client, $this->options);
    }

    public function webhooks(): Webhooks
    {
        return new Webhooks($this->client, $this->options);
    }

    public function workspaceMemberships(): WorkspaceMemberships
    {
        return new WorkspaceMemberships($this->client, $this->options);
    }

    public function workspaces(): Workspaces
    {
        return new Workspaces($this->client, $this->options);
    }
}
