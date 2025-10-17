<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Payment Providers Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for various payment providers
    |
    */

    'iyzico' => [
        'api_url' => env('IYZICO_API_URL', 'https://api.iyzipay.com'),
        'api_key' => env('IYZICO_API_KEY'),
        'secret_key' => env('IYZICO_SECRET_KEY'),
        'merchant_id' => env('IYZICO_MERCHANT_ID'),
    ],

    'paytr' => [
        'api_url' => env('PAYTR_API_URL', 'https://www.paytr.com'),
        'merchant_id' => env('PAYTR_MERCHANT_ID'),
        'merchant_key' => env('PAYTR_MERCHANT_KEY'),
        'merchant_salt' => env('PAYTR_MERCHANT_SALT'),
    ],

    'garanti' => [
        'api_url' => env('GARANTI_API_URL', 'https://api.garanti.com'),
        'terminal_id' => env('GARANTI_TERMINAL_ID'),
        'merchant_id' => env('GARANTI_MERCHANT_ID'),
        'password' => env('GARANTI_PASSWORD'),
    ],

    'akbank' => [
        'api_url' => env('AKBANK_API_URL', 'https://api.akbank.com'),
        'merchant_id' => env('AKBANK_MERCHANT_ID'),
        'merchant_key' => env('AKBANK_MERCHANT_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    */

    'default_provider' => env('DEFAULT_PAYMENT_PROVIDER', 'iyzico'),
    'default_currency' => 'TRY',
    'default_installment_count' => 1,
    'max_installment_count' => 12,
];
