<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Facades\Asana;

$operations = json_decode(file_get_contents(__DIR__.'/Fixtures/operations.json'), true);

it('covers the API', fn () => expect(count($operations))->toBeGreaterThanOrEqual(267));

it('sends every operation as the spec describes', function (array $operation) {
    $item = ['gid' => '1'];
    Http::fake(['*' => Http::response(['data' => $operation['list'] ? [$item] : $item])]);

    $result = Asana::{$operation['endpoint']}()->{$operation['method']}(...$operation['arguments']);

    match (true) {
        $operation['list'] => expect($result->map(fn ($item) => class_basename($item))->all())->toBe([$operation['returns']]),
        $operation['returns'] === 'void' => expect($result)->toBeNull(),
        default => expect(class_basename($result))->toBe($operation['returns']),
    };
    Http::assertSentCount(1);
    Http::assertSent(fn (Request $request) => $request->method() === $operation['verb']
        && Str::before($request->url(), '?') === "https://app.asana.com/api/1.0{$operation['url']}"
        && $request->hasHeader('Authorization', 'Bearer test-token'));
})->with(array_combine(array_column($operations, 'operation'), array_map(fn ($o) => [$o], $operations)));
