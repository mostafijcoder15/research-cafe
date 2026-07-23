<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    | Set CORS_ALLOWED_ORIGINS in .env as a comma-separated list, e.g.:
    | CORS_ALLOWED_ORIGINS=http://research_applicant.test,https://example.com
    |
    */

    // Include cafe-signin so cross-origin login from rs-applicant works
    // (form POST + any XHR). api/* kept for API clients.
    'paths' => [
        'api/*',
        'cafe-signin',
        'cafe/cafe-signin',
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('CORS_ALLOWED_ORIGINS', ''))
    ))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Required when the browser sends cookies / session on cross-origin requests
    'supports_credentials' => true,

];
