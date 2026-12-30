<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Exceptions\PaymentRequiredException;
use JDias95\LaravelAsana\Facades\Asana;

// These call Asana for real. They make their own project and delete it, but use a throwaway workspace anyway:
// ASANA_TEST_TOKEN=... ASANA_TEST_WORKSPACE=... vendor/bin/pest tests/Live

beforeEach(function () {
    [$token, $this->workspace] = [getenv('ASANA_TEST_TOKEN'), getenv('ASANA_TEST_WORKSPACE')];

    if (! $token || ! $this->workspace) {
        $this->markTestSkipped('Set ASANA_TEST_TOKEN and ASANA_TEST_WORKSPACE to run the live tests.');
    }

    Http::allowStrayRequests();
    Config::set('asana.token', $token);
    $this->project = Asana::projects()->create(['workspace' => $this->workspace, 'name' => 'laravel-asana live test '.Str::random(6)])->gid;
});

afterEach(function () {
    if (isset($this->project)) {
        Asana::projects()->delete($this->project);
    }
});

/** Runs a check that needs a paid Asana plan, and skips only that check on a free one. */
function onPaidPlan(Closure $check): void
{
    try {
        $check();
    } catch (PaymentRequiredException) {
        expect(true)->toBeTrue();
    }
}

it('works with tasks', function () {
    $created = Asana::tasks()->create(['projects' => [$this->project], 'name' => 'First', 'notes' => 'Some notes'], fields: ['name', 'notes']);
    expect($created)->name->toBe('First')->notes->toBe('Some notes');

    $task = Asana::tasks()->get($created->gid, fields: ['name', 'created_at']);
    expect($task->has('notes'))->toBeFalse()->and($task->created_at?->isToday())->toBeTrue();

    expect(Asana::tasks()->update($created->gid, ['completed' => true], fields: ['completed']))->completed->toBeTrue()
        ->and(Asana::tasks()->getForProject($this->project)->pluck('gid')->all())->toBe([$created->gid]);

    // Search lags behind changes, so this checks only that Asana accepts the request.
    onPaidPlan(fn () => expect(Asana::tasks()->search($this->workspace, ['projects.any' => $this->project]))->not->toBeNull());
});

it('uploads a file', function () {
    $task = Asana::tasks()->create(['projects' => [$this->project], 'name' => 'With a file']);

    expect(Asana::attachments()->upload($task->gid, 'Hello', 'résumé.txt', fields: ['name']))->name->toBe('résumé.txt')
        ->and(Asana::attachments()->upload($task->gid, 'Hello', '100%25 done.txt', fields: ['name']))->name->toBe('100%25 done.txt')
        ->and(Asana::attachments()->attachUrl($task->gid, 'https://example.com', 'Example', fields: ['name']))->name->toBe('Example');
});

it('adds a member and reads the membership back', function () {
    $me = Asana::users()->get('me')->gid;
    $membership = Asana::memberships()->create(['parent' => $this->project, 'member' => $me, 'access_level' => 'admin']);

    expect(Asana::memberships()->get($membership->gid))->gid->toBe($membership->gid)->parent->gid->toBe($this->project);
});

it('starts both event feeds', function () {
    expect(Asana::events()->getForResource($this->project))->needsFullSync->toBeTrue()->sync->not->toBeEmpty()
        ->and(Asana::events()->getForWorkspace($this->workspace))->needsFullSync->toBeTrue()->sync->not->toBeEmpty();
});

it('accepts a list in the query', function () {
    onPaidPlan(function () {
        $periods = Asana::timePeriods()->getAll(['workspace' => $this->workspace])->take(2)->pluck('gid')->all();

        expect(Asana::goals()->getAll(['workspace' => $this->workspace, 'time_periods' => $periods])->take(1)->all())->toBeArray();
    });
});
