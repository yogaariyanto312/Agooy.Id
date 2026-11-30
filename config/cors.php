<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | The SPA is served by this same application, so the public API only ever
    | gets called from its own origin and does not need to be readable from
    | anywhere else. Laravel's default is a wildcard, which is harmless here
    | (no cookies, no credentials, public data) but reads as a misconfiguration
    | to anyone auditing the site — so it is spelled out instead.
    |
    | Set CORS_ALLOWED_ORIGINS (comma separated) if the frontend ever moves to
    | its own domain.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    'allowed_origins' => array_values(array_filter(
        array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', rtrim((string) env('APP_URL'), '/'))))
    )),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Accept', 'Content-Type', 'X-Requested-With'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
