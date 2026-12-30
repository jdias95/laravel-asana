<?php

use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use JDias95\LaravelAsana\AsanaServiceProvider;
use JDias95\LaravelAsana\Webhooks\AsanaEventReceived;
use JDias95\LaravelAsana\Webhooks\AsanaWebhook;

beforeEach(fn () => migrateWebhooks());

function webhook(): AsanaWebhook
{
    return AsanaWebhook::create(['token' => 'abc', 'resource_gid' => '12']);
}

/** @param  array<string, mixed>  $body */
function deliver(string $url, array $body, string $secret): TestResponse
{
    return test()->postJson($url, $body, ['X-Hook-Signature' => hash_hmac('sha256', json_encode($body), $secret)]);
}

it('answers each request as designed', function () {
    $webhook = AsanaWebhook::create(['token' => 'abc', 'resource_gid' => '12']);
    $url = '/asana/webhook/abc';

    deliver($url, ['events' => []], '')->assertUnauthorized();                    // no secret stored yet
    $this->postJson($url, [], ['X-Hook-Secret' => 's3cret'])->assertOk()->assertHeader('X-Hook-Secret', 's3cret');
    $this->postJson($url, [], ['X-Hook-Secret' => 'attacker'])->assertForbidden();
    expect($webhook->refresh()->secret)->toBe('s3cret');

    deliver($url, ['events' => []], 's3cret')->assertOk();
    deliver($url, ['events' => []], 'wrong')->assertUnauthorized();
    $this->postJson($url, ['events' => []])->assertUnauthorized();
    deliver('/asana/webhook/unknown', ['events' => []], 's3cret')->assertNotFound();
});

it('dispatches one event per change, without exposing the secret', function () {
    Event::fake();
    webhook()->claim('s3cret');

    deliver('/asana/webhook/abc', ['events' => [
        ['action' => 'changed', 'resource' => ['gid' => '12', 'resource_type' => 'task'], 'change' => ['field' => 'name', 'action' => 'changed']],
        ['action' => 'deleted', 'resource' => ['gid' => '13']],
    ]], 's3cret')->assertOk();

    Event::assertDispatchedTimes(AsanaEventReceived::class, 2);
    Event::assertDispatched(fn (AsanaEventReceived $e) => $e->event->action === 'changed' && $e->event->resource?->gid === '12'
        && $e->webhook->token === 'abc' && ! Str::contains(serialize($e), 's3cret'));
});

it('refuses a handshake after five minutes', function () {
    $webhook = webhook();
    $this->travel(6)->minutes();

    $this->postJson('/asana/webhook/abc', [], ['X-Hook-Secret' => 's3cret'])->assertForbidden();
    expect($webhook->refresh()->secret)->toBeNull();
});

it('never stores a blank secret', function () {
    $webhook = webhook();

    $this->postJson('/asana/webhook/abc', [], ['X-Hook-Secret' => ''])->assertUnauthorized();
    expect($webhook->refresh()->secret)->toBeNull();
});

it('encrypts the secret and hides it', function () {
    webhook()->claim('s3cret');

    expect(DB::table('asana_webhooks')->value('secret'))->not->toContain('s3cret')
        ->and(AsanaWebhook::first()->secret)->toBe('s3cret')
        ->and(AsanaWebhook::first()->toArray())->not->toHaveKey('secret');
});

it('lets only one of two handshakes win', function () {
    webhook();
    [$first, $second] = [AsanaWebhook::first(), AsanaWebhook::first()];

    expect([$first->claim('first'), $second->claim('second')])->toBe([true, false])->and(AsanaWebhook::first()->secret)->toBe('first');
});

it('treats a blank path as off and ignores stray slashes', function (string $path, ?string $url) {
    Route::setRoutes(new RouteCollection);
    Config::set('asana.webhooks.path', $path);
    (new AsanaServiceProvider(App::getFacadeRoot()))->boot();
    Route::getRoutes()->refreshNameLookups();
    expect(Route::has('asana.webhook') ? URL::route('asana.webhook', 'abc', false) : null)->toBe($url);
})->with([['', null], ['/', null], ['/asana/webhook/ ', '/asana/webhook/abc']]);

it('offers the migration', function () {
    expect(ServiceProvider::pathsToPublish(AsanaServiceProvider::class, 'asana-migrations'))->toHaveCount(1);

    (require __DIR__.'/../database/migrations/2026_12_29_000000_create_asana_webhooks_table.php')->down();
    expect(Schema::hasTable('asana_webhooks'))->toBeFalse();
});
