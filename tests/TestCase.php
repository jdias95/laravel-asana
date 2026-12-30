<?php

namespace Asana\Tests;

use Asana\AsanaServiceProvider;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    protected function setUp(): void
    {
        // Parallel processes would otherwise write the same two cache files, which Windows refuses.
        if ($process = Env::get('TEST_TOKEN')) {
            $_SERVER['APP_PACKAGES_CACHE'] = "bootstrap/cache/packages-{$process}.php";
            $_SERVER['APP_SERVICES_CACHE'] = "bootstrap/cache/services-{$process}.php";
        }

        parent::setUp();

        Http::preventStrayRequests();
    }

    protected function getPackageProviders($app): array
    {
        return [AsanaServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        Config::set([
            'app.key' => 'base64:'.base64_encode('a 32 byte key used only in tests'),
            'app.url' => 'https://app.test',
            'asana.token' => 'test-token',
            'asana.webhooks.path' => 'asana/webhook',
            'database.default' => 'testing',
        ]);
    }
}
