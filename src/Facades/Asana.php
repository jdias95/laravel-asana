<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Facades;

use Illuminate\Support\Facades\Facade;
use JDias95\LaravelAsana\AsanaManager;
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

/**
 * @method static AsanaManager withToken(string $token)
 * @method static AccessRequests accessRequests()
 * @method static Agents agents()
 * @method static AiStudio aiStudio()
 * @method static Allocations allocations()
 * @method static Attachments attachments()
 * @method static AuditLog auditLog()
 * @method static BatchRequests batch()
 * @method static Budgets budgets()
 * @method static CustomFieldSettings customFieldSettings()
 * @method static CustomFields customFields()
 * @method static CustomTypes customTypes()
 * @method static Events events()
 * @method static Exports exports()
 * @method static GoalRelationships goalRelationships()
 * @method static Goals goals()
 * @method static Jobs jobs()
 * @method static Memberships memberships()
 * @method static Notifications notifications()
 * @method static OooEntries oooEntries()
 * @method static OrganizationExports organizationExports()
 * @method static PortfolioMemberships portfolioMemberships()
 * @method static Portfolios portfolios()
 * @method static ProjectBriefs projectBriefs()
 * @method static ProjectMemberships projectMemberships()
 * @method static ProjectPortfolioSettings projectPortfolioSettings()
 * @method static ProjectStatuses projectStatuses()
 * @method static ProjectTemplates projectTemplates()
 * @method static Projects projects()
 * @method static Rates rates()
 * @method static Reactions reactions()
 * @method static Records records()
 * @method static Roles roles()
 * @method static Rules rules()
 * @method static Sections sections()
 * @method static StatusUpdates statusUpdates()
 * @method static Stories stories()
 * @method static Tables tables()
 * @method static Tags tags()
 * @method static TaskTemplates taskTemplates()
 * @method static Tasks tasks()
 * @method static TeamMemberships teamMemberships()
 * @method static Teams teams()
 * @method static TimePeriods timePeriods()
 * @method static TimeTrackingCategories timeTrackingCategories()
 * @method static TimeTrackingEntries timeTrackingEntries()
 * @method static TimesheetApprovalStatuses timesheetApprovalStatuses()
 * @method static Typeahead typeahead()
 * @method static UserTaskLists userTaskLists()
 * @method static Users users()
 * @method static Webhooks webhooks()
 * @method static WorkspaceMemberships workspaceMemberships()
 * @method static Workspaces workspaces()
 *
 * @see AsanaManager
 */
final class Asana extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AsanaManager::class;
    }
}
