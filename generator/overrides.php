<?php

use JDias95\LaravelAsana\Concerns\ReadsEventFeeds;
use JDias95\LaravelAsana\Concerns\UploadsAttachments;
use JDias95\LaravelAsana\Webhooks\SubscribesToWebhooks;

// Every decision about the generated code that Asana's spec cannot make.
return [

    // Tags to leave out, by how they start. "Command" tags repeat other operations for Asana's own command line tool.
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

    // Data classes whose gid can be missing. Anywhere else, that is an error.
    'optionalGid' => ['AuditLogEventActor'],

    // Hand-written methods to add to an endpoint: endpoint class => trait.
    'traits' => [
        'Attachments' => UploadsAttachments::class,
        'Events' => ReadsEventFeeds::class,
        'Webhooks' => SubscribesToWebhooks::class,
    ],

    // Data classes that hand-written code needs.
    'classes' => ['Attachment', 'Event'],

    // Operations that may change their method name, by operation ID. Only for a major release.
    'acceptedRenames' => [],

];
