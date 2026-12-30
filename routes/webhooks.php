<?php

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Webhooks\ReceiveWebhookController;

Route::post(Str::trim(Config::string('asana.webhooks.path'), '/ ').'/{asanaWebhook}', ReceiveWebhookController::class)
    ->middleware(SubstituteBindings::class)
    ->name('asana.webhook');
