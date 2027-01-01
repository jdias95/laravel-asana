<?php

use Asana\Concerns\ReadsEventFeeds;
use Asana\Concerns\UploadsAttachments;
use Asana\Webhooks\SubscribesToWebhooks;

// Every decision about the generated code that Asana's spec cannot make.
return [

    // Tags to leave out, by how they start. "Command" is a separate Asana product, whose API may still change without notice.
    'excludedTags' => ['Command'],

    // Operations written by hand, by operation ID.
    'handwritten' => ['getEvents', 'getWorkspaceEvents', 'createAttachmentForObject'],

    // Endpoints whose tag makes a poor name: tag => [class, accessor].
    'endpoints' => [
        'AI Studio usage API' => ['AiStudio', 'aiStudio'],
        'Audit log API' => ['AuditLog', 'auditLog'],
        'Batch API' => ['BatchRequests', 'batch'],
    ],

    // Method names, by operation ID.
    'methods' => [
        'createBatchRequest' => 'submit',
        'createStatusForObject' => 'create',
        'deleteStatus' => 'delete',
        'getAiStudioRuns' => 'getRuns',
        'getAiStudioSeats' => 'getSeats',
        'getAuditLogEvents' => 'getEvents',
        'getParentGoalsForGoal' => 'getParents',
        'getReactionsOnObject' => 'getForObject',
        'getStatus' => 'get',
        'getStatusesForObject' => 'getForObject',
        'getTaskForCustomID' => 'getByCustomId',
        'getUserForWorkspace' => 'getOneForWorkspace',
        'instantiateProject' => 'instantiate',
        'instantiateTask' => 'instantiate',
        'projectSaveAsTemplate' => 'saveAsTemplate',
        'removeFollowerForTask' => 'removeFollowers',
        'searchProjectsForWorkspace' => 'search',
        'searchRecordsForWorkspace' => 'search',
        'searchTasksForWorkspace' => 'search',
        'typeaheadForWorkspace' => 'search',
    ],

    // Data class names, by schema.
    'schemas' => [
        'AsanaNamedResource' => 'Reference',
        'AsanaResource' => 'Reference',
    ],

    // Extra arguments for Client::paginate(), for lists that do not page like the others, by operation ID.
    'paging' => [
        'getAuditLogEvents' => 'untilEmpty: true',
        'getUsers' => "limitNeeds: ['workspace', 'team']",
    ],

    // Searches that also take filters named after a custom field, which the spec only describes in words, by operation ID.
    'customFieldFilters' => ['searchProjectsForWorkspace', 'searchRecordsForWorkspace', 'searchTasksForWorkspace'],

    // Operations that really send back an empty record, although the spec promises a full one, by operation ID.
    'emptyReplies' => ['insertEnumOptionForCustomField'],

    // Data classes whose gid can be missing. Anywhere else, that is an error.
    'optionalGid' => ['AuditLogEventActor'],

    // Date-times that the spec describes as plain text: data class.property, or the name of a query option.
    'dateTimes' => ['CustomFieldDateValue.date_time', 'completed_since'],

    // Handwritten methods to add to an endpoint: endpoint class => trait.
    'traits' => [
        'Attachments' => UploadsAttachments::class,
        'Events' => ReadsEventFeeds::class,
        'Webhooks' => SubscribesToWebhooks::class,
    ],

    // Data classes that handwritten code needs.
    'classes' => ['Attachment', 'Event'],

    // Operations that may change their method name, by operation ID. Only for a breaking release.
    'acceptedRenames' => [],

];
