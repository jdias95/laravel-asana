<?php

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Generator\Changes;

/** @return array<string, mixed> */
function operation(string $method, string $path = '/tasks/{task_gid}', string $verb = 'GET', mixed ...$changes): array
{
    return [
        'operation' => "{$method}Task", 'verb' => $verb, 'path' => $path, 'endpoint' => 'tasks', 'method' => $method,
        'arguments' => ['1'], 'url' => '/tasks/1', 'returns' => 'Task', 'list' => false, ...$changes,
    ];
}

/**
 * @param  list<array<string, mixed>>  $oldOperations
 * @param  list<array<string, mixed>>  $newOperations
 * @param  array<string, array<string, mixed>>  $oldSamples
 * @param  array<string, array<string, mixed>>  $newSamples
 */
function changes(array $oldOperations = [], array $newOperations = [], array $oldSamples = [], array $newSamples = []): Changes
{
    return new Changes(...array_map(Collection::make(...), [$oldOperations, $newOperations, $oldSamples, $newSamples]));
}

it('finds nothing when nothing changed', function () {
    $changes = changes([operation('get')], [operation('get')], ['Task' => ['gid' => 'text']], ['Task' => ['gid' => 'text']]);

    expect($changes)->isBreaking()->toBeFalse()->toMarkdown()->toBe("Nothing changed.\n");
});

it('reports additions, which break nothing', function () {
    $changes = changes(
        [operation('get')], [operation('get'), operation('delete', verb: 'DELETE')],
        ['Task' => ['gid' => 'text']], ['Task' => ['gid' => 'text', 'notes' => 'text'], 'Story' => ['gid' => 'text', 'text' => 'text']],
    );

    expect($changes->added()->all())->toBe(['tasks()->delete()', 'Task::$notes', 'Story'])
        ->and($changes->isBreaking())->toBeFalse();
});

it('reports removals', function () {
    $changes = changes(
        [operation('get'), operation('delete', verb: 'DELETE')], [operation('get')],
        ['Task' => ['gid' => 'text', 'notes' => 'text'], 'Story' => ['gid' => 'text']], ['Task' => ['gid' => 'text']],
    );

    expect($changes->removed()->all())->toBe(['tasks()->delete()', 'Task::$notes', 'Story'])
        ->and($changes->added())->toBeEmpty()
        ->and($changes->isBreaking())->toBeTrue();
});

it('reports a method that has a new name, by operation', function () {
    $changes = changes([operation('get')], [operation('find')]);

    expect($changes->renamed()->all())->toBe(['findTask' => 'tasks()->get() is now tasks()->find()'])
        ->and($changes->added())->toBeEmpty()
        ->and($changes->removed())->toBeEmpty()
        ->and($changes->isBreaking())->toBeTrue();
});

it('reports a method that returns or requires something else', function (array $change) {
    $changes = changes([operation('get')], [operation('get', ...$change)]);

    expect($changes->retyped()->all())->toBe(['tasks()->get()'])->and($changes->isBreaking())->toBeTrue();
})->with([[['returns' => 'Story']], [['list' => true]], [['arguments' => ['1', ['workspace' => '1']]]]]);

it('reports a property with a different type', function () {
    $changes = changes(oldSamples: ['Task' => ['size' => 'text']], newSamples: ['Task' => ['size' => 7]]);

    expect($changes->retyped()->all())->toBe(['Task::$size'])->and($changes->isBreaking())->toBeTrue();
});

it('writes a report', function () {
    $changes = changes([operation('get'), operation('delete', verb: 'DELETE')], [operation('find'), operation('create', '/tasks', 'POST')]);

    expect($changes->toMarkdown())->toBe(<<<'MARKDOWN'
        **This update is breaking.**

        ### Added

        - `tasks()->create()`

        ### Renamed

        - `tasks()->get() is now tasks()->find()`

        ### Removed

        - `tasks()->delete()`

        MARKDOWN);
});
