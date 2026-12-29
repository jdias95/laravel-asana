<?php

use Illuminate\Support\Str;
use JDias95\LaravelAsana\Generator\Generator;

it('returns every generated file, sorted by path', function () {
    $files = (new Generator(spec(), overrides(['traits' => ['Extras' => 'App\Extra']])))->files();

    expect($files->keys()->all())->toBe([
        'generator/spec.json',
        'src/Data/Gadget.php',
        'src/Data/Holder.php',
        'src/Data/Reference.php',
        'src/Data/Widget.php',
        'src/Data/WidgetBox.php',
        'src/Data/WidgetPhoto.php',
        'src/Endpoints/Extras.php',
        'src/Endpoints/Widgets.php',
        'src/Facades/Asana.php',
        'src/ProvidesEndpoints.php',
        'tests/Fixtures/operations.json',
        'tests/Fixtures/samples.json',
    ])
        ->and($files['generator/spec.json'])->toBe("{\n    \"commit\": \"fixture\"\n}\n")
        ->and(json_decode($files['tests/Fixtures/operations.json'], true))->toHaveCount(7)
        ->and(json_decode($files['tests/Fixtures/samples.json'], true))->toHaveKeys(['Widget', 'Holder']);
});

it('gives the facade and the manager a method per endpoint', function () {
    $files = (new Generator(spec(), overrides(['traits' => ['Extras' => 'App\Extra']])))->files();

    expect($files['src/Facades/Asana.php'])
        ->toContain('@method static AsanaManager withToken(string $token)')
        ->toContain('@method static Extras extras()')
        ->toContain('@method static Widgets widgets()')
        ->and($files['src/ProvidesEndpoints.php'])
        ->toContain('public function extras(): Extras')
        ->toContain('return new Widgets($this->client, $this->options);');
});

it('writes valid PHP', function () {
    (new Generator(spec(), overrides()))->files()
        ->filter(fn (string $contents, string $path): bool => Str::endsWith($path, '.php'))
        ->each(fn (string $contents) => expect(token_get_all($contents, TOKEN_PARSE))->not->toBeEmpty());
});

it('keeps released operations that Asana has since deprecated', function () {
    expect((new Generator(spec(), overrides(), ['getOldWidget']))->files()['src/Endpoints/Widgets.php'])->toContain('getOld(');
});
