<?php

use Asana\Exceptions\AsanaException;
use Asana\Exceptions\AuthenticationException;
use Asana\Exceptions\ConnectionFailedException;
use Asana\Exceptions\ForbiddenException;
use Asana\Exceptions\NotFoundException;
use Asana\Exceptions\PaymentRequiredException;
use Asana\Exceptions\RateLimitException;
use Asana\Exceptions\ValidationException;
use Asana\Http\Client;
use Asana\Http\RequestOptions;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;

function send(string $method = 'GET', array $query = [], ?array $data = null, array $fields = []): array
{
    return App::make(Client::class)->send($method, '/tasks', App::make(RequestOptions::class), $query, $data, $fields);
}

it('sends the token, the fields and Asana-style booleans', function () {
    Http::fake(['*' => Http::response(['data' => []])]);
    send(query: ['archived' => false, 'section' => null, 'time_periods' => ['1', '2']], fields: ['name', 'due_on']);

    Http::assertSent(fn (Request $r) => Str::startsWith($r->url(), 'https://app.asana.com/api/1.0/tasks?')
        && $r->hasHeader('Authorization', 'Bearer test-token')
        && $r->data() === ['archived' => 'false', 'time_periods' => '1,2', 'opt_fields' => 'name,due_on']);
});

it('wraps the body in data and sends an empty body as an object', function () {
    Http::fake(['*' => Http::response(['data' => []])]);
    send('POST', data: ['name' => 'Hi', 'completed' => false]);
    send('POST', data: []);

    Http::assertSent(fn (Request $r) => $r->body() === '{"data":{"name":"Hi","completed":false}}');
    Http::assertSent(fn (Request $r) => $r->body() === '{"data":{}}');
});

it('sends the headers from the config', function () {
    Http::fake(['*' => Http::response(['data' => []])]);
    Config::set('asana.headers', ['Asana-Enable' => 'new_thing']);
    App::make(Client::class)->send('GET', '/tasks', App::make(RequestOptions::class)->with(timeout: 5));

    Http::assertSent(fn (Request $r) => $r->hasHeader('Asana-Enable', 'new_thing') && $r->hasHeader('Authorization', 'Bearer test-token'));
});

it('refuses field names in the place of query options', function () {
    Http::fake();
    expect(fn () => send(query: ['name', 'due_on']))->toThrow(AsanaException::class, 'fields:');
    Http::assertNothingSent();
});

it('sends date objects as ISO 8601 at any depth', function () {
    Http::fake(['*' => Http::response(['data' => []])]);
    $date = Date::parse('2026-01-02 03:04:05', 'UTC');
    send(query: ['modified_since' => $date]);
    send('POST', data: ['nested' => ['at' => $date->toDateTimeImmutable()]]);

    Http::assertSent(fn (Request $r) => $r->method() === 'GET' && $r['modified_since'] === '2026-01-02T03:04:05+00:00');
    Http::assertSent(fn (Request $r) => $r->method() === 'POST' && $r['data']['nested']['at'] === '2026-01-02T03:04:05+00:00');
});

it('waits for Retry-After on a 429, even for a POST', function () {
    Sleep::fake();
    Http::fakeSequence()->push([], 429, ['Retry-After' => '7'])->push(['data' => []]);
    send('POST', data: []);
    Sleep::assertSequence([Sleep::for(7000)->milliseconds()]);
});

it('backs off when a 429 has no usable Retry-After', function (array $headers) {
    Sleep::fake();
    Http::fakeSequence()->push([], 429, $headers)->push([], 429, $headers)->push(['data' => []]);
    send();
    Sleep::assertSequence([Sleep::for(500)->milliseconds(), Sleep::for(1000)->milliseconds()]);
})->with([[[]], [['Retry-After' => 'soon']]]);

it('gives up at once when Retry-After is above the cap', function () {
    Http::fake(['*' => Http::response([], 429, ['Retry-After' => '600'])]);
    expect(fn () => send())->toThrow(fn (RateLimitException $e) => expect($e->retryAfter())->toBe(600));
    Http::assertSentCount(1);
});

it('retries failures only when repeating is safe', function (string $method, int $sent) {
    Sleep::fake();
    Http::fake(['*' => Http::response([], 500)]);
    expect(fn () => send($method))->toThrow(AsanaException::class, 'status 500');
    Http::assertSentCount($sent);
})->with([['GET', 3], ['PUT', 3], ['DELETE', 3], ['POST', 1]]);

it('maps each status to its exception and keeps the messages', function (int $status, string $class) {
    Http::fake(['*' => Http::response(['errors' => [['message' => 'First'], ['message' => 'Second']]], $status)]);
    expect(fn () => send())->toThrow(function (AsanaException $e) use ($class, $status) {
        expect($e)->toBeInstanceOf($class)->getMessage()->toBe('First')
            ->and($e->errors()->all())->toBe(['First', 'Second'])->and($e->response?->status())->toBe($status);
    });
})->with([[400, ValidationException::class], [401, AuthenticationException::class], [402, PaymentRequiredException::class],
    [403, ForbiddenException::class], [404, NotFoundException::class], [418, AsanaException::class]]);

it('refuses to send without a token', function (?string $token) {
    Http::fake();
    Config::set('asana.token', $token);
    expect(fn () => send())->toThrow(AuthenticationException::class, 'ASANA_TOKEN');
    Http::assertNothingSent();
})->with([null, '']);

it('reports a dropped connection', function (string $method, int $sent) {
    Sleep::fake();
    $attempts = 0;
    Http::fake(function () use (&$attempts) {
        $attempts++;

        return Http::failedConnection();
    });

    expect(fn () => send($method))->toThrow(ConnectionFailedException::class);
    expect($attempts)->toBe($sent);
})->with([['GET', 3], ['POST', 1]]);

it('changes the token and options on a copy', function () {
    $timeouts = [];
    Http::fake(function (Request $request, array $options) use (&$timeouts) {
        $timeouts[$request->header('Authorization')[0]] = $options['timeout'];

        return Http::response(['data' => []]);
    });
    $client = App::make(Client::class);
    $options = App::make(RequestOptions::class);

    $client->withToken('other')->send('GET', '/tasks', $options->with(timeout: 5));
    $client->send('GET', '/tasks', $options);

    expect($timeouts)->toBe(['Bearer other' => 5, 'Bearer test-token' => 30]);
});

it('reports a reply that was cut off', function () {
    // What Laravel throws when the connection drops after the status has arrived.
    Http::fake(fn () => throw new RequestException(new Response(new PsrResponse(403))));

    expect(fn () => send())->toThrow(ConnectionFailedException::class);
});

it('reports a redirect that leads nowhere', function () {
    Http::fake(['*' => Http::response('', 304)]);

    expect(fn () => send())->toThrow(AsanaException::class);
});
