<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Facades;

use Asana\AsanaManager;
use Asana\Endpoints\AccessRequests;
use Asana\Endpoints\Agents;
use Asana\Endpoints\AiStudio;
use Asana\Endpoints\Allocations;
use Asana\Endpoints\Attachments;
use Asana\Endpoints\AuditLog;
use Asana\Endpoints\BatchRequests;
use Asana\Endpoints\Budgets;
use Asana\Endpoints\CustomFields;
use Asana\Endpoints\CustomFieldSettings;
use Asana\Endpoints\CustomTypes;
use Asana\Endpoints\Events;
use Asana\Endpoints\Exports;
use Asana\Endpoints\GoalRelationships;
use Asana\Endpoints\Goals;
use Asana\Endpoints\Jobs;
use Asana\Endpoints\Memberships;
use Asana\Endpoints\Notifications;
use Asana\Endpoints\OooEntries;
use Asana\Endpoints\OrganizationExports;
use Asana\Endpoints\PortfolioMemberships;
use Asana\Endpoints\Portfolios;
use Asana\Endpoints\ProjectBriefs;
use Asana\Endpoints\ProjectMemberships;
use Asana\Endpoints\ProjectPortfolioSettings;
use Asana\Endpoints\Projects;
use Asana\Endpoints\ProjectStatuses;
use Asana\Endpoints\ProjectTemplates;
use Asana\Endpoints\Rates;
use Asana\Endpoints\Reactions;
use Asana\Endpoints\Records;
use Asana\Endpoints\Roles;
use Asana\Endpoints\Rules;
use Asana\Endpoints\Sections;
use Asana\Endpoints\StatusUpdates;
use Asana\Endpoints\Stories;
use Asana\Endpoints\Tables;
use Asana\Endpoints\Tags;
use Asana\Endpoints\Tasks;
use Asana\Endpoints\TaskTemplates;
use Asana\Endpoints\TeamMemberships;
use Asana\Endpoints\Teams;
use Asana\Endpoints\TimePeriods;
use Asana\Endpoints\TimesheetApprovalStatuses;
use Asana\Endpoints\TimeTrackingCategories;
use Asana\Endpoints\TimeTrackingEntries;
use Asana\Endpoints\Typeahead;
use Asana\Endpoints\Users;
use Asana\Endpoints\UserTaskLists;
use Asana\Endpoints\Webhooks;
use Asana\Endpoints\WorkspaceMemberships;
use Asana\Endpoints\Workspaces;
use Illuminate\Support\Facades\Facade;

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
