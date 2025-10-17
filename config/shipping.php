<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shipping Providers Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for various shipping providers
    |
    */

    'aras' => [
        'api_url' => env('ARAS_API_URL', 'https://api.aras.com'),
        'api_key' => env('ARAS_API_KEY'),
        'api_secret' => env('ARAS_API_SECRET'),
        'customer_code' => env('ARAS_CUSTOMER_CODE'),
        'sender_name' => env('ARAS_SENDER_NAME', 'Ticaret Marketplace'),
    ],

    'yurtici' => [
        'api_url' => env('YURTICI_API_URL', 'https://api.yurtici.com'),
        'api_key' => env('YURTICI_API_KEY'),
        'customer_id' => env('YURTICI_CUSTOMER_ID'),
        'sender_name' => env('YURTICI_SENDER_NAME', 'Ticaret Marketplace'),
    ],

    'mng' => [
        'api_url' => env('MNG_API_URL', 'https://api.mng.com'),
        'api_key' => env('MNG_API_KEY'),
        'customer_code' => env('MNG_CUSTOMER_CODE'),
        'sender_name' => env('MNG_SENDER_NAME', 'Ticaret Marketplace'),
    ],

    'surat' => [
        'api_url' => env('SURAT_API_URL', 'https://api.surat.com'),
        'api_key' => env('SURAT_API_KEY'),
        'customer_id' => env('SURAT_CUSTOMER_ID'),
        'sender_name' => env('SURAT_SENDER_NAME', 'Ticaret Marketplace'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    */

    'default_provider' => env('DEFAULT_SHIPPING_PROVIDER', 'aras'),
    'default_package_type' => 'package',
    'default_weight_unit' => 'kg',
    'default_dimension_unit' => 'cm',
];
