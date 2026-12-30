<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Access token
    |--------------------------------------------------------------------------
    |
    | A personal access token, service account token or OAuth access token.
    | Asana::withToken() uses a different one for the calls that follow it.
    |
    */

    'token' => env('ASANA_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Requests
    |--------------------------------------------------------------------------
    |
    | "timeout" is in seconds. "attempts" counts every try, including the first.
    | "max_retry_after" is the longest wait, in seconds, that Asana may ask for
    | when it limits requests. Above it, the request fails straight away.
    | "headers" go with every request, such as "Asana-Enable" or
    | "Asana-Disable" to choose when an announced change applies to you.
    |
    */

    'timeout' => 30,

    'attempts' => 3,

    'max_retry_after' => 60,

    'headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Webhooks
    |--------------------------------------------------------------------------
    |
    | Set "path" (for example "asana/webhook") to receive webhooks, and publish
    | the migration with the "asana-migrations" tag. Set "url" when Asana must
    | use a different address from APP_URL, such as a tunnel.
    |
    */

    'webhooks' => [

        'path' => env('ASANA_WEBHOOK_PATH'),

        'url' => env('ASANA_WEBHOOK_URL'),

    ],

];
