<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;
use SplFileInfo;

#[Signature('asana:generate
    {--latest : Use the newest version of Asana\'s spec}
    {--commit= : Use this commit of github.com/Asana/openapi}
    {--report= : Also write what changed to this file, inside the package folder}')]
#[Description('Generate the endpoint and data classes from Asana\'s OpenAPI spec')]
final class GenerateCommand extends Command
{
    /** Everything in these is generated. */
    private const array FOLDERS = ['src/Data', 'src/Endpoints', 'src/Facades'];

    /** @param  string  $root  the package folder */
    public function __construct(private readonly string $root)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        try {
            $this->generate();
        } catch (RuntimeException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function generate(): void
    {
        $spec = Spec::download($this->commit());
        $overrides = OverrideRules::load("{$this->root}/generator/overrides.php");
        $operations = $this->read('tests/Fixtures/operations.json');
        $samples = $this->read('tests/Fixtures/samples.json');

        $files = (new Generator($spec, $overrides, $operations->pluck('operation')->values()->all()))->files();
        $newOperations = Collection::fromJson($files['tests/Fixtures/operations.json']);
        $newSamples = Collection::fromJson($files['tests/Fixtures/samples.json']);
        $changes = new Changes($operations, $newOperations, $samples, $newSamples);

        // Nothing is written until everything that could go wrong has been checked.
        $this->refuseRenames($changes, $overrides);
        $stale = $this->existingFiles($files)->diff($files->keys());

        $files->each(function (string $contents, string $path): void {
            File::ensureDirectoryExists(File::dirname("{$this->root}/{$path}"));
            File::put("{$this->root}/{$path}", $contents);
        });
        $stale->each(fn (string $path): bool => File::delete("{$this->root}/{$path}"));
        $this->format();

        if ($this->option('report') !== null) {
            File::put("{$this->root}/{$this->option('report')}", $changes->toMarkdown());
        }

        $endpoints = $files->keys()->filter(fn (string $path): bool => Str::startsWith($path, 'src/Endpoints/'));
        $this->line($changes->toMarkdown());
        $this->components->info("{$newOperations->count()} operations, {$endpoints->count()} endpoints, {$newSamples->count()} data classes.");
    }

    private function commit(): string
    {
        return match (true) {
            (bool) $this->option('latest') => Spec::latestCommit(),
            $this->option('commit') !== null => $this->option('commit'),
            default => File::json("{$this->root}/generator/spec.json")['commit'],
        };
    }

    /** @return Collection<array-key, mixed> */
    private function read(string $path): Collection
    {
        return File::exists("{$this->root}/{$path}") ? Collection::make(File::json("{$this->root}/{$path}")) : Collection::make();
    }

    private function refuseRenames(Changes $changes, OverrideRules $overrides): void
    {
        $refused = $changes->renamed()->except($overrides->acceptedRenames);

        if ($refused->isNotEmpty()) {
            throw new RuntimeException(<<<TEXT
                Renaming a released method breaks every app that calls it:
                {$refused->join("\n")}
                Keep the old name under "methods" in overrides.php or, for a major release, list {$refused->keys()->join(', ')} under "acceptedRenames".
                TEXT);
        }
    }

    /**
     * The generated files that are already there. Any other file in their place is a mistake that must not be overwritten or deleted.
     *
     * @param  Collection<string, string>  $files
     * @return Collection<int, string>
     */
    private function existingFiles(Collection $files): Collection
    {
        $existing = Collection::make(self::FOLDERS)
            ->filter(fn (string $folder): bool => File::isDirectory("{$this->root}/{$folder}"))
            ->flatMap(fn (string $folder): array => Collection::make(File::files("{$this->root}/{$folder}"))
                ->map(fn (SplFileInfo $file): string => "{$folder}/{$file->getFilename()}")
                ->all())
            ->concat($files->keys()->filter(fn (string $path): bool => Str::endsWith($path, '.php') && File::exists("{$this->root}/{$path}")))
            ->unique()
            ->values();

        $handwritten = $existing->reject(fn (string $path): bool => Str::startsWith(File::get("{$this->root}/{$path}"), Str::trim(DataClasses::HEADER)));

        if ($handwritten->isNotEmpty()) {
            throw new RuntimeException("{$handwritten->join(', ')} was not generated, but is where generated code goes. Move it elsewhere in src.");
        }

        return $existing;
    }

    private function format(): void
    {
        $result = Process::path($this->root)->timeout(300)->run([PHP_BINARY, 'vendor/bin/pint', '--quiet', ...self::FOLDERS, 'src/ProvidesEndpoints.php']);

        if ($result->failed()) {
            throw new RuntimeException("Pint could not format the generated files.\n{$result->output()}{$result->errorOutput()}");
        }
    }
}
