<?php

return [
    /*
    |--------------------------------------------------------------------------
    | M-PESA API Configuration
    |--------------------------------------------------------------------------
    */

    'environment' => env('MPESA_ENVIRONMENT', 'sandbox'),

    'sandbox' => [
        'consumer_key' => env('MPESA_SANDBOX_CONSUMER_KEY', ''),
        'consumer_secret' => env('MPESA_SANDBOX_CONSUMER_SECRET', ''),
        'passkey' => env('MPESA_SANDBOX_PASSKEY', ''),
        'shortcode' => env('MPESA_SANDBOX_SHORTCODE', '174379'),
        'callback_url' => env('MPESA_SANDBOX_CALLBACK_URL', ''),
        'base_url' => 'https://sandbox.safaricom.co.ke',
    ],

    'production' => [
        'consumer_key' => env('MPESA_PRODUCTION_CONSUMER_KEY', ''),
        'consumer_secret' => env('MPESA_PRODUCTION_CONSUMER_SECRET', ''),
        'passkey' => env('MPESA_PRODUCTION_PASSKEY', ''),
        'shortcode' => env('MPESA_PRODUCTION_SHORTCODE', ''),
        'callback_url' => env('MPESA_PRODUCTION_CALLBACK_URL', ''),
        'base_url' => 'https://api.safaricom.co.ke',
    ],

    'initiator_name' => env('MPESA_INITIATOR_NAME', ''),
    'initiator_password' => env('MPESA_INITIATOR_PASSWORD', ''),
    'security_credential' => env('MPESA_SECURITY_CREDENTIAL', ''),

    'timeout_url' => env('MPESA_TIMEOUT_URL', ''),
    'result_url' => env('MPESA_RESULT_URL', ''),
];
