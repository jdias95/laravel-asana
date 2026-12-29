<?php

namespace JDias95\LaravelAsana;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AsanaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/asana.php', 'asana');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/asana.php' => $this->app->configPath('asana.php')], 'asana-config');
        $this->publishesMigrations([__DIR__.'/../database/migrations' => $this->app->databasePath('migrations')], 'asana-migrations');

        // Apps that only call the API should not get a route.
        if (Str::trim(Config::get('asana.webhooks.path') ?? '', '/ ') !== '') {
            $this->loadRoutesFrom(__DIR__.'/../routes/webhooks.php');
        }
    }
}
