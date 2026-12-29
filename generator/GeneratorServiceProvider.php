<?php

namespace JDias95\LaravelAsana\Generator;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

/** Registers the generator while developing this package. Apps that install the package never load it. */
final class GeneratorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->when(GenerateCommand::class)->needs('$root')->give(File::dirname(__DIR__));
        $this->commands([GenerateCommand::class]);
    }
}
