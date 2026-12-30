<?php

use Asana\Exceptions\AsanaException;
use Asana\Http\Client;
use Asana\Http\RequestOptions;
use Asana\Tests\Fixtures\Widgets;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

function widgets(): Widgets
{
    return new Widgets(App::make(Client::class), App::make(RequestOptions::class));
}

it('fetches a page only when it is needed', function () {
    Http::fakeSequence()->push(['data' => [['gid' => '1'], ['gid' => '2']], 'next_page' => ['offset' => 'abc']])->push(['data' => [['gid' => '3']], 'next_page' => null]);
    $all = widgets()->getAll();
    Http::assertNothingSent();

    expect($all->take(2)->pluck('gid')->all())->toBe(['1', '2']);
    Http::assertSentCount(1);
    Http::assertSent(fn (Request $r) => $r['limit'] === 100);
});

it('refuses field names in the place of the query options of a list', function () {
    Http::fake();
    expect(fn () => widgets()->getAll(['name'])->all())->toThrow(AsanaException::class, 'fields:');
    Http::assertNothingSent();
});

it('follows every page and keeps a given limit', function () {
    Http::fakeSequence()->push(['data' => [['gid' => '1']], 'next_page' => ['offset' => 'abc']])->push(['data' => [['gid' => '2']], 'next_page' => null]);
    expect(widgets()->getAll(['limit' => 1])->pluck('gid')->all())->toBe(['1', '2']);
    Http::assertSent(fn (Request $r) => ($r['offset'] ?? null) === 'abc' && $r['limit'] === 1);
});

it('keeps an ID inside its own URL segment', function () {
    Http::fake(['*' => Http::response(['data' => ['gid' => '1']])]);
    widgets()->get('1/children?x=1');
    Http::assertSent(fn (Request $r) => $r->url() === 'https://app.asana.com/api/1.0/widgets/1%2Fchildren%3Fx%3D1');
});

it('refuses a blank ID before sending', function (string $id) {
    Http::fake();
    expect(fn () => widgets()->get($id))->toThrow(AsanaException::class, 'blank');
    Http::assertNothingSent();
})->with(['', ' ', '.', '..']);

it('reports a reply that is not JSON', function () {
    Http::fake(['*' => Http::response('<html>Maintenance</html>')]);
    expect(fn () => widgets()->get('1'))->toThrow(AsanaException::class);
    expect(fn () => widgets()->getAll()->all())->toThrow(AsanaException::class);
});

it('changes options on a copy', function () {
    Sleep::fake();
    Http::fake(['*' => Http::response([], 500)]);
    $widgets = widgets();
    expect(fn () => $widgets->timeout(5)->retry(1)->get('1'))->toThrow(AsanaException::class);
    Http::assertSentCount(1);
    expect(fn () => $widgets->get('1'))->toThrow(AsanaException::class);
    Http::assertSentCount(4);
});

it('returns a list without pages as a collection', function () {
    Http::fake(['*/gadgets/9/widgets' => Http::response(['data' => [['gid' => '1'], ['gid' => '2']]])]);

    expect(widgets()->getForGadget('9')->pluck('gid')->all())->toBe(['1', '2']);
});

it('does not mistake a reply without data for an empty list', function (string $body) {
    Http::fake(['*' => Http::response($body)]);

    expect(fn () => widgets()->getAll()->all())->toThrow(AsanaException::class, 'data')
        ->and(fn () => widgets()->getForGadget('9'))->toThrow(AsanaException::class, 'data');
})->with(['', '{"message":"Down for maintenance"}', '{"data":null}']);
