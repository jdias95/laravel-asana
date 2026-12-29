<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use Illuminate\Testing\PendingCommand;
use JDias95\LaravelAsana\Generator\GenerateCommand;
use JDias95\LaravelAsana\Generator\GeneratorServiceProvider;
use JDias95\LaravelAsana\Generator\Spec;

beforeEach(function () {
    $this->commit = 'test-'.Str::random(20);
    $this->root = sys_get_temp_dir()."/laravel-asana-{$this->commit}";
    File::makeDirectory("{$this->root}/generator", recursive: true);
    File::put("{$this->root}/generator/spec.json", json_encode(['commit' => $this->commit]));
    $this->writeOverrides = fn (array $changes = []) => File::put(
        "{$this->root}/generator/overrides.php",
        '<?php return '.var_export(['excludedTags' => ['Command'], 'handwritten' => ['uploadFileForWidget'], 'schemas' => ['AsanaNamedResource' => 'Reference'], ...$changes], true).';',
    );
    ($this->writeOverrides)();

    App::register(GeneratorServiceProvider::class);
    App::when(GenerateCommand::class)->needs('$root')->give($this->root);
    Process::fake();
    Http::fake([
        "https://raw.githubusercontent.com/Asana/openapi/{$this->commit}/*" => Http::response(File::get(__DIR__.'/../Fixtures/spec.yaml')),
        'https://api.github.com/*' => Http::response([['sha' => $this->commit]]),
        '*' => Http::response('404: Not Found', 404),
    ]);
});

afterEach(function () {
    File::deleteDirectory($this->root);
    File::delete(Spec::cachePath($this->commit));
});

function generate(string $options = ''): PendingCommand
{
    return test()->artisan("asana:generate {$options}");
}

it('writes the package, says what changed and formats it', function () {
    generate()->expectsOutputToContain('widgets()->getAll()')->expectsOutputToContain('7 operations, 1 endpoints, 6 data classes')->assertSuccessful();

    expect(File::get("{$this->root}/src/Endpoints/Widgets.php"))->toContain('class Widgets')
        ->and(File::json("{$this->root}/tests/Fixtures/operations.json"))->toHaveCount(7);
    Process::assertRan(fn ($process) => $process->path === $this->root && $process->command[1] === 'vendor/bin/pint');
});

it('changes nothing the second time', function () {
    generate()->assertSuccessful()->execute();
    generate()->expectsOutputToContain('Nothing changed.')->assertSuccessful();
});

it('uses the newest spec when asked', function () {
    File::put("{$this->root}/generator/spec.json", '{"commit": "old"}');

    generate('--latest')->assertSuccessful()->execute();

    expect(File::json("{$this->root}/generator/spec.json"))->toBe(['commit' => $this->commit]);
});

it('uses a given commit', function () {
    File::put("{$this->root}/generator/spec.json", '{"commit": "old"}');

    generate("--commit={$this->commit}")->assertSuccessful()->execute();

    expect(File::json("{$this->root}/generator/spec.json"))->toBe(['commit' => $this->commit]);
});

it('writes a report', function () {
    generate('--report=changes.md')->assertSuccessful()->execute();

    expect(File::get("{$this->root}/changes.md"))->toStartWith("### Added\n\n- `");
});

it('deletes generated files that are no longer needed', function () {
    generate()->assertSuccessful()->execute();
    File::copy("{$this->root}/src/Data/Widget.php", "{$this->root}/src/Data/Old.php");

    generate()->assertSuccessful()->execute();

    expect(File::exists("{$this->root}/src/Data/Old.php"))->toBeFalse()->and(File::exists("{$this->root}/src/Data/Widget.php"))->toBeTrue();
});

it('stops before it could overwrite or delete a hand-written file', function (string $path) {
    File::ensureDirectoryExists(File::dirname("{$this->root}/{$path}"));
    File::put("{$this->root}/{$path}", '<?php // mine');

    generate()->expectsOutputToContain($path)->assertFailed()->execute();

    expect(File::get("{$this->root}/{$path}"))->toBe('<?php // mine')->and(File::exists("{$this->root}/src/Endpoints/Widgets.php"))->toBeFalse();
})->with(['src/Data/Mine.php', 'src/Data/Widget.php', 'src/ProvidesEndpoints.php']);

it('explains a failed download and writes nothing', function () {
    generate('--commit=missing')->expectsOutputToContain("Could not download Asana's spec at missing.")->assertFailed()->execute();

    expect(File::exists("{$this->root}/src"))->toBeFalse();
});

it('refuses to rename a released method until an override accepts it', function () {
    generate()->assertSuccessful()->execute();
    ($this->writeOverrides)(['methods' => ['getHolder' => 'findHolder']]);

    generate()->expectsOutputToContain('widgets()->getHolder() is now widgets()->findHolder()')->assertFailed()->execute();
    expect(File::get("{$this->root}/src/Endpoints/Widgets.php"))->toContain('getHolder(');

    ($this->writeOverrides)(['methods' => ['getHolder' => 'findHolder'], 'acceptedRenames' => ['getHolder']]);
    generate()->assertSuccessful()->execute();
    expect(File::get("{$this->root}/src/Endpoints/Widgets.php"))->toContain('findHolder(');
});

it('says so when the files cannot be formatted', function () {
    Process::fake(['*' => Process::result(errorOutput: 'Pint is missing', exitCode: 1)]);

    generate()->expectsOutputToContain('Pint is missing')->assertFailed();
});
