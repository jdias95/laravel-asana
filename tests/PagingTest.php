<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use JDias95\LaravelAsana\Facades\Asana;

it('stops at the end of the audit log, although Asana always offers another page', function () {
    Http::fakeSequence()
        ->push(['data' => [['gid' => '1']], 'next_page' => ['offset' => 'a']])
        ->push(['data' => [['gid' => '2']], 'next_page' => ['offset' => 'b']])
        ->push(['data' => [], 'next_page' => ['offset' => 'b']]);

    expect(Asana::auditLog()->getEvents('1')->pluck('gid')->all())->toBe(['1', '2']);
    Http::assertSentCount(3);
});

it('reads past an empty page in every other list', function () {
    Http::fakeSequence()
        ->push(['data' => [], 'next_page' => ['offset' => 'a']])
        ->push(['data' => [['gid' => '1']], 'next_page' => null]);

    expect(Asana::tasks()->getForProject('1')->pluck('gid')->all())->toBe(['1']);
});

it('reads audit log events by someone who is not a user', function () {
    Http::fake(['*' => Http::response(['data' => [['gid' => '1', 'actor' => ['actor_type' => 'anonymous']]], 'next_page' => null])]);

    expect(Asana::auditLog()->getEvents('1')->first()?->actor)->gid->toBeNull()->actor_type->toBe('anonymous');
});

it('limits the list of users only when Asana allows it', function (array $query, ?int $limit) {
    Http::fake(['*' => Http::response(['data' => [], 'next_page' => null])]);
    Asana::users()->getAll($query)->all();

    Http::assertSent(fn (Request $request) => ($request->data()['limit'] ?? null) == $limit);
})->with([
    'everyone' => [[], null],
    'a blank filter' => [['workspace' => null], null],
    'a workspace' => [['workspace' => '1'], 100],
    'a team' => [['team' => '1'], 100],
]);
