<?php

return [
    'base_url' => env('WASSIMO_PAYMENT_BASE_URL', 'http://127.0.0.1:9053'),
    'timeout' => (int) env('WASSIMO_PAYMENT_TIMEOUT', 15),
    'default_currency' => env('WASSIMO_DEFAULT_CURRENCY', 'AED'),

    'platform' => [
        'api_token' => env('WASSIMO_PLATFORM_API_TOKEN'),
        'webhook_secret' => env('WASSIMO_PLATFORM_WEBHOOK_SECRET'),
        'method' => env('WASSIMO_PLATFORM_PAYMENT_METHOD'),
    ],

    'tenant' => [
        'method' => env('WASSIMO_TENANT_PAYMENT_METHOD'),
    ],

    'currencies' => [
        'EGP' => 2,
        'SAR' => 2,
        'USD' => 2,
        'EUR' => 2,
        'AED' => 2,
    ],

    'webhook_tolerance_seconds' => (int) env('WASSIMO_WEBHOOK_TOLERANCE_SECONDS', 300),
];
