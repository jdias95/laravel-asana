<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use JDias95\LaravelAsana\AsanaManager;
use JDias95\LaravelAsana\Data\Membership;
use JDias95\LaravelAsana\Facades\Asana;

it('uses another token without changing the default', function () {
    Http::fake(['*' => Http::response(['data' => ['gid' => '1']])]);

    Asana::withToken('other')->tasks()->get('1');
    Asana::tasks()->get('1');

    $tokens = Http::recorded()->map(fn (array $pair) => $pair[0]->header('Authorization')[0]);
    expect($tokens->all())->toBe(['Bearer other', 'Bearer test-token']);
});

it('is shared and can be injected', function () {
    expect(App::make(AsanaManager::class))->toBe(App::make(AsanaManager::class))->toBe(Asana::getFacadeRoot());
});

it('returns a record for an operation that answers with one of several kinds', function () {
    Http::fake(['*/memberships/1' => Http::response(['data' => ['gid' => '1', 'resource_type' => 'membership']])]);

    expect(Asana::memberships()->get('1'))->toBeInstanceOf(Membership::class)->resource_type->toBe('membership');
});

it('sends what it is given', function () {
    Http::fake(['*' => Http::response(['data' => ['gid' => '1']])]);

    Asana::tasks()->timeout(5)->create(['name' => 'Write docs', 'projects' => ['2']], fields: ['name']);

    Http::assertSent(fn (Request $request) => $request->method() === 'POST'
        && $request['data'] === ['name' => 'Write docs', 'projects' => ['2']]
        && $request->toPsrRequest()->getUri()->getQuery() === 'opt_fields=name');
});
