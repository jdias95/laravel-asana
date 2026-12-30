<?php

use Asana\AsanaServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;

it('has working defaults', function () {
    expect(Config::integer('asana.timeout'))->toBe(30)
        ->and(Config::integer('asana.attempts'))->toBe(3)
        ->and(Config::integer('asana.max_retry_after'))->toBe(60)
        ->and(Config::array('asana.headers'))->toBe([]);
});

it('publishes the config file', function () {
    expect(AsanaServiceProvider::pathsToPublish(AsanaServiceProvider::class, 'asana-config'))->toHaveCount(1);
});

it('publishes a migration with a date, which Laravel replaces with the current one', function () {
    $folder = array_key_first(AsanaServiceProvider::pathsToPublish(AsanaServiceProvider::class, 'asana-migrations'));

    expect(File::files($folder))->toHaveCount(1)
        ->and(File::files($folder)[0]->getFilename())->toMatch('/^\d{4}_\d{2}_\d{2}_\d{6}_create_asana_webhooks_table\.php$/');
});
