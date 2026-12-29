<?php

use JDias95\LaravelAsana\Generator\Naming;
use JDias95\LaravelAsana\Generator\OverrideRules;

function naming(): Naming
{
    return new Naming(OverrideRules::load(__DIR__.'/../../generator/overrides.php'));
}

it('names methods without repeating the endpoint', function (string $tag, string $id, string $path, string $expected) {
    expect(naming()->method($tag, ['operationId' => $id, 'path' => $path]))->toBe($expected);
})->with([
    ['Tasks', 'getTasks', '/tasks', 'getAll'],
    ['Tasks', 'getTask', '/tasks/{task_gid}', 'get'],
    ['Tasks', 'getTasksForProject', '/projects/{project_gid}/tasks', 'getForProject'],
    ['Tasks', 'addFollowersForTask', '/tasks/{task_gid}/addFollowers', 'addFollowers'],
    ['Time tracking entries', 'getTimeTrackingEntriesForTask', '/tasks/{task_gid}/time_tracking_entries', 'getForTask'],
    ['Status updates', 'getStatus', '/status_updates/{status_update_gid}', 'get'],
]);

it('names data classes after the record', function (string $schema, string $expected) {
    expect(naming()->dataClass($schema))->toBe($expected);
})->with([['TaskResponse', 'Task'], ['TaskCompact', 'Task'], ['AccessRequestResponse', 'AccessRequest'], ['AsanaNamedResource', 'Reference']]);

it('names endpoints after their tag unless an override says otherwise', function (string $tag, string $class, string $accessor) {
    expect(naming())->endpoint($tag)->toBe($class)->accessor($tag)->toBe($accessor);
})->with([['Time tracking entries', 'TimeTrackingEntries', 'timeTrackingEntries'], ['Batch API', 'BatchRequests', 'batch']]);
