<?php

namespace JDias95\LaravelAsana;

use Illuminate\Support\ServiceProvider;

class AsanaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/asana.php', 'asana');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/asana.php' => $this->app->configPath('asana.php')], 'asana-config');
    }
}
