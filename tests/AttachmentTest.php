<?php

use Asana\Facades\Asana;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;

it('uploads text or a stream, and sends it whole again after a 429', function (mixed $contents) {
    Sleep::fake();
    $bodies = [];
    Http::fake(function (Request $request) use (&$bodies) {
        $bodies[] = $request->body();

        return count($bodies) === 1 ? Http::response([], 429, ['Retry-After' => '1']) : Http::response(['data' => ['gid' => '5']]);
    });

    expect(Asana::attachments()->upload('1', $contents, 'résumé.pdf')->gid)->toBe('5')->and($bodies)->toHaveCount(2);
    foreach ($bodies as $body) {
        expect($body)->toContain('file body')->toContain('r%C3%A9sum%C3%A9.pdf')->toContain('name="parent"');
    }
})->with(['text' => 'file body', 'stream' => fn () => tap(fopen('php://temp', 'r+'), fn ($s) => fwrite($s, 'file body') && rewind($s))]);

it('sends any file name in the form that Asana reads correctly', function (string $filename, string $sent) {
    Http::fake(['*' => Http::response(['data' => ['gid' => '5']])]);
    Asana::attachments()->upload('1', 'file body', $filename);

    Http::assertSent(fn (Request $request) => $request->hasFile('file', filename: $filename)
        && Str::contains($request->body(), "Content-Disposition: form-data; name=\"file\"; filename*=UTF-8''{$sent}\r\n"));
})->with([
    ['My report (1).pdf', 'My%20report%20%281%29.pdf'],
    ['résumé.pdf', 'r%C3%A9sum%C3%A9.pdf'],
    ['100%25 "done".pdf', '100%2525%20%22done%22.pdf'],
    ["a\r\nb.pdf", 'a%0D%0Ab.pdf'],
]);

it('attaches a link', function () {
    Http::fake(['*' => Http::response(['data' => ['gid' => '5', 'name' => 'Docs']])]);

    expect(Asana::attachments()->attachUrl('1', 'https://example.com', 'Docs', fields: ['name'])->name)->toBe('Docs');
    Http::assertSent(fn (Request $request) => $request->isMultipart()
        && $request->url() === 'https://app.asana.com/api/1.0/attachments?opt_fields=name'
        && array_column($request->data(), 'contents', 'name') === [
            'resource_subtype' => 'external', 'parent' => '1', 'url' => 'https://example.com', 'name' => 'Docs',
        ]);
});

it('sends a stream that can be read only once whole again on a retry', function () {
    Sleep::fake();
    $bodies = [];
    Http::fake(function (Request $request) use (&$bodies) {
        $bodies[] = $request->body();

        return count($bodies) === 1 ? Http::response([], 429) : Http::response(['data' => ['gid' => '5']]);
    });

    Asana::attachments()->upload('1', popen('echo file body', 'r'), 'a.txt');

    expect($bodies)->toHaveCount(2)->each->toContain('file body');
});
