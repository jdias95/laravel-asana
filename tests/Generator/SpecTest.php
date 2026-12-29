<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Generator\Spec;

it('merges allOf parts and reads through references', function () {
    expect(spec()->flatten(['$ref' => '#/components/schemas/WidgetResponse'])['properties'])->toHaveKeys(['gid', 'name', 'created_at']);
});

it('merges anyOf variants, falling back to a named resource when they disagree', function () {
    $holder = spec()->flatten(['$ref' => '#/components/schemas/HolderResponse']);
    expect($holder['properties'])->toHaveKeys(['gid', 'widget', 'gadget'])
        ->and(spec()->reference($holder['properties']['parent']))->toBe('AsanaNamedResource');
});

it('leaves a union with a plain value unmerged', function () {
    expect(spec()->flatten(spec()->schema('WidgetRequest')['properties']['label']))->toHaveKey('oneOf');
});

it('lists operations with their path, verb and shared parameters', function () {
    expect(spec()->operations()->firstWhere('operationId', 'getWidget'))->verb->toBe('GET')->path->toBe('/widgets/{widget_gid}')->parameters->toHaveKey('widget_gid');
});

it('requires nothing from a merged union', function () {
    expect(spec()->flatten(['$ref' => '#/components/schemas/HolderResponse']))->not->toHaveKey('required');
});

it('reads through a reference wrapped to describe it', function () {
    expect(spec()->reference(spec()->schema('WidgetResponse')['allOf'][1]['properties']['parent']))->toBe('WidgetCompact')
        ->and(spec()->reference(['type' => 'string']))->toBeNull();
});

it('downloads a commit once', function () {
    $commit = 'test-'.Str::random(20);
    Http::fake(["https://raw.githubusercontent.com/Asana/openapi/{$commit}/defs/asana_oas.yaml" => Http::response(File::get(__DIR__.'/../Fixtures/spec.yaml'))]);

    expect(Spec::download($commit))->commit->toBe($commit)->has('WidgetResponse')->toBeTrue()
        ->and(Spec::download($commit)->has('WidgetResponse'))->toBeTrue();
    Http::assertSentCount(1);

    File::delete(Spec::cachePath($commit));
});

it('explains a failed download and keeps no copy', function () {
    Http::fake(['*' => Http::response('404: Not Found', 404)]);

    expect(fn () => Spec::download('missing'))->toThrow(RuntimeException::class, "Could not download Asana's spec at missing. Check your connection and that the commit exists.")
        ->and(File::exists(Spec::cachePath('missing')))->toBeFalse();
});

it('finds the newest commit that changed the spec', function () {
    Http::fake(['https://api.github.com/repos/Asana/openapi/commits*' => Http::sequence([Http::response([['sha' => 'abc']]), Http::response([], 403)])]);

    expect(Spec::latestCommit())->toBe('abc')
        ->and(fn () => Spec::latestCommit())->toThrow(RuntimeException::class, "Could not ask GitHub for Asana's newest spec.");
    Http::assertSent(fn (Request $request) => $request['path'] === 'defs/asana_oas.yaml');
});
