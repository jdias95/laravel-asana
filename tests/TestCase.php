<?php

namespace JDias95\LaravelAsana\Tests;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use JDias95\LaravelAsana\AsanaServiceProvider;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    protected function setUp(): void
    {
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
