<?php

use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Data\Webhook;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JDias95\LaravelAsana\Exceptions\ForbiddenException;
use JDias95\LaravelAsana\Exceptions\NotFoundException;
use JDias95\LaravelAsana\Exceptions\ValidationException;
use JDias95\LaravelAsana\Exceptions\WebhookException;
use JDias95\LaravelAsana\Facades\Asana;
use JDias95\LaravelAsana\Webhooks\AsanaWebhook;

beforeEach(fn () => migrateWebhooks());

function subscribe(string $secret = 's3cret', ?string $returned = null): Webhook
{
    Http::fake(['*/webhooks' => function (Request $request) use ($secret, $returned) {
        test()->postJson(parse_url($request['data']['target'], PHP_URL_PATH), [], ['X-Hook-Secret' => $secret])->assertOk();

        return Http::response(['data' => ['gid' => '77'], 'X-Hook-Secret' => $returned ?? $secret], 201);
    }, '*/webhooks/77' => Http::response(['data' => []])]);

    return Asana::webhooks()->subscribe('12', [['resource_type' => 'task', 'action' => 'changed']]);
}

it('completes the handshake and stores the webhook', function () {
    expect(subscribe()->gid)->toBe('77')
        ->and(AsanaWebhook::sole())->webhook_gid->toBe('77')->resource_gid->toBe('12')->secret->toBe('s3cret');
    Http::assertSent(fn (Request $r) => Str::startsWith($r['data']['target'], 'https://app.test/asana/webhook/')
        && $r['data']['filters'] === [['resource_type' => 'task', 'action' => 'changed']]);
});

it('removes the pending row when the secrets differ', function () {
    expect(fn () => subscribe(returned: 'other'))->toThrow(WebhookException::class);
    expect(AsanaWebhook::count())->toBe(0);
});

it('does not trust a reply when no handshake arrived', function () {
    Http::fake(['*/webhooks' => Http::response(['data' => ['gid' => '77']], 201)]);

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(WebhookException::class);
    expect(AsanaWebhook::count())->toBe(0);
});

it('uses the webhook address from the config, such as a tunnel', function (?string $url, string $expected) {
    Config::set('asana.webhooks.url', $url);
    subscribe();

    Http::assertSent(fn (Request $request) => Str::startsWith($request['data']['target'], $expected));
})->with([['https://tunnel.test/', 'https://tunnel.test/asana/webhook/'], ['', 'https://app.test/asana/webhook/']]);

it('leaves out filters when there are none', function () {
    Http::fake(['*/webhooks' => Http::response(['errors' => [['message' => 'No']]], 400)]);

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(ValidationException::class);
    Http::assertSent(fn (Request $request) => array_keys($request['data']) === ['resource', 'target']);
});

it('removes the pending row when Asana refuses', function () {
    Http::fake(['*/webhooks' => Http::response(['errors' => [['message' => 'No such resource']]], 400)]);

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(ValidationException::class, 'No such resource');
    expect(AsanaWebhook::count())->toBe(0);
});

it('explains a failure inside a database transaction', function () {
    Http::fake(['*/webhooks' => Http::response(['errors' => [['message' => 'The handshake failed']]], 400)]);

    expect(fn () => DB::transaction(fn () => Asana::webhooks()->subscribe('12')))->toThrow(function (WebhookException $exception) {
        expect($exception->getMessage())->toContain('transaction')->toContain('The handshake failed')
            ->and($exception->getPrevious())->toBeInstanceOf(ValidationException::class);
    });
    expect(AsanaWebhook::count())->toBe(0);
});

it('explains how to turn webhooks on', function () {
    Http::fake();
    Route::setRoutes(new RouteCollection);

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(function (WebhookException $exception) {
        expect($exception->getMessage())->toContain('asana.webhooks.path')->toContain('asana-migrations');
    });
    Http::assertNothingSent();
});

it('unsubscribes at Asana, then removes the row', function () {
    subscribe();
    Asana::webhooks()->unsubscribe('77');

    Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && Str::endsWith($request->url(), '/webhooks/77'));
    expect(AsanaWebhook::count())->toBe(0);
});

it('keeps the row when Asana refuses to unsubscribe', function () {
    subscribe();
    Http::swap(new Factory);
    Http::fake(['*' => Http::response([], 403)]);

    expect(fn () => Asana::webhooks()->unsubscribe('77'))->toThrow(ForbiddenException::class);
    expect(AsanaWebhook::count())->toBe(1);
});

it('removes the pending row when the reply has no webhook', function () {
    Http::fake(['*/webhooks' => function (Request $request) {
        test()->postJson(parse_url($request['data']['target'], PHP_URL_PATH), [], ['X-Hook-Secret' => 's3cret']);

        return Http::response(['X-Hook-Secret' => 's3cret'], 201);
    }]);

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(AsanaException::class);
    expect(AsanaWebhook::count())->toBe(0);
});

it('forgets a webhook that Asana has already deleted', function () {
    subscribe();
    Http::swap(new Factory);
    Http::fake(['*' => Http::response([], 404)]);

    Asana::webhooks()->unsubscribe('77');
    expect(AsanaWebhook::count())->toBe(0);
});

it('reports a wrong webhook ID', function () {
    subscribe();
    Http::swap(new Factory);
    Http::fake(['*' => Http::response([], 404)]);

    expect(fn () => Asana::webhooks()->unsubscribe('78'))->toThrow(NotFoundException::class);
    expect(AsanaWebhook::sole()->webhook_gid)->toBe('77');
});

it('removes the pending row after any other error', function () {
    Http::fake(fn () => throw new LogicException('Not from Asana'));

    expect(fn () => Asana::webhooks()->subscribe('12'))->toThrow(LogicException::class);
    expect(AsanaWebhook::count())->toBe(0);
});

it('does not blame a transaction for a failure that has nothing to do with it', function () {
    Http::fake(['*/webhooks' => Http::response(['errors' => [['message' => 'Missing scope']]], 403)]);

    expect(fn () => DB::transaction(fn () => Asana::webhooks()->subscribe('12')))->toThrow(ForbiddenException::class, 'Missing scope');
});

it('works in an app that encrypts its models with another key', function () {
    AsanaWebhook::encryptUsing(new Encrypter(str_repeat('k', 32), 'AES-256-CBC'));

    try {
        subscribe();
        expect(AsanaWebhook::sole()->secret)->toBe('s3cret');
    } finally {
        AsanaWebhook::encryptUsing(null);
    }
});

it('works in an app with its own "webhook" route model', function () {
    Route::bind('webhook', fn () => abort(404));

    expect(subscribe()->gid)->toBe('77');
});
