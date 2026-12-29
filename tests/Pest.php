<?php

use Illuminate\Support\Arr;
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
