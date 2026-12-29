<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JDias95\LaravelAsana\Exceptions\ForbiddenException;
use JDias95\LaravelAsana\Facades\Asana;

it('reads a page of events', function () {
    Http::fake(['*' => Http::response(['data' => [['action' => 'added']], 'sync' => 'next', 'has_more' => true])]);
    expect(Asana::events()->getForResource('1', 'abc'))->events->toHaveCount(1)->sync->toBe('next')->hasMore->toBeTrue()->needsFullSync->toBeFalse();
    Http::assertSent(fn (Request $r) => $r['resource'] === '1' && $r['sync'] === 'abc');
});

it('turns a 412 into an empty page with a fresh token', function () {
    Http::fake(['*' => Http::response(['errors' => [['message' => 'expired']], 'sync' => 'fresh'], 412)]);
    expect(Asana::events()->getForWorkspace('1'))->events->toBeEmpty()->sync->toBe('fresh')->needsFullSync->toBeTrue();
});

it('asks for the events of a workspace', function () {
    Http::fake(['*' => Http::response(['data' => [], 'sync' => 'next', 'has_more' => false])]);

    expect(Asana::events()->getForWorkspace('1', 'abc'))->hasMore->toBeFalse();
    Http::assertSent(fn (Request $request) => $request->url() === 'https://app.asana.com/api/1.0/workspaces/1/events?sync=abc');
});

it('throws every other failure', function (int $status, array $body, string $class) {
    Http::fake(['*' => Http::response($body, $status)]);

    expect(fn () => Asana::events()->getForResource('1'))->toThrow($class);
})->with([
    'no access' => [403, [], ForbiddenException::class],
    'a 412 without a fresh token' => [412, [], AsanaException::class],
]);
