<?php

use Illuminate\Support\Facades\Config;
use JDias95\LaravelAsana\AsanaServiceProvider;

it('has working defaults', function () {
    expect(Config::integer('asana.timeout'))->toBe(30)
        ->and(Config::integer('asana.attempts'))->toBe(3)
        ->and(Config::integer('asana.max_retry_after'))->toBe(60);
});

it('publishes the config file', function () {
    expect(AsanaServiceProvider::pathsToPublish(AsanaServiceProvider::class, 'asana-config'))->toHaveCount(1);
});
