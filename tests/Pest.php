<?php

use Illuminate\Support\Arr;
use JDias95\LaravelAsana\Generator\OverrideRules;
use JDias95\LaravelAsana\Generator\Spec;
use JDias95\LaravelAsana\Tests\TestCase;
use Symfony\Component\Yaml\Yaml;

pest()->extend(TestCase::class)->in(__DIR__);

/**
 * The made-up spec in Fixtures/spec.yaml, with any values replaced by path.
 *
 * @param  array<string, mixed>  $changes
 */
function spec(array $changes = []): Spec
{
    $document = Yaml::parseFile(__DIR__.'/Fixtures/spec.yaml');

    foreach ($changes as $path => $value) {
        Arr::set($document, $path, $value);
    }

    return new Spec('fixture', $document);
}

/**
 * Overrides that suit the made-up spec, with any of them replaced.
 *
 * @param  array<string, array<array-key, mixed>>  $changes
 */
function overrides(array $changes = []): OverrideRules
{
    return new OverrideRules(...[
        'excludedTags' => ['Command'],
        'handwritten' => ['uploadFileForWidget'],
        'schemas' => ['AsanaNamedResource' => 'Reference'],
        ...$changes,
    ]);
}

/** Creates the webhooks table in the test database, which is empty for every test. */
function migrateWebhooks(): void
{
    (require __DIR__.'/../database/migrations/2026_12_29_000000_create_asana_webhooks_table.php')->up();
}
