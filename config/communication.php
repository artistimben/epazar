<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Communication Providers Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for SMS and Email providers
    |
    */

    'sms' => [
        'netgsm' => [
            'api_url' => env('NETGSM_API_URL', 'https://api.netgsm.com.tr'),
            'username' => env('NETGSM_USERNAME'),
            'password' => env('NETGSM_PASSWORD'),
            'sender_name' => env('NETGSM_SENDER_NAME', 'Ticaret'),
        ],

        'iletimerkezi' => [
            'api_url' => env('ILETIMERKEZI_API_URL', 'https://api.iletimerkezi.com'),
            'username' => env('ILETIMERKEZI_USERNAME'),
            'password' => env('ILETIMERKEZI_PASSWORD'),
            'sender_name' => env('ILETIMERKEZI_SENDER_NAME', 'Ticaret'),
        ],
    ],

    'email' => [
        'sendgrid' => [
            'api_url' => env('SENDGRID_API_URL', 'https://api.sendgrid.com'),
            'api_key' => env('SENDGRID_API_KEY'),
            'from_email' => env('SENDGRID_FROM_EMAIL', 'noreply@ticaret.com'),
            'from_name' => env('SENDGRID_FROM_NAME', 'Ticaret Marketplace'),
        ],

        'mailgun' => [
            'api_url' => env('MAILGUN_API_URL', 'https://api.mailgun.net'),
            'api_key' => env('MAILGUN_API_KEY'),
            'domain' => env('MAILGUN_DOMAIN'),
            'from_email' => env('MAILGUN_FROM_EMAIL', 'noreply@ticaret.com'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    */

    'default_sms_provider' => env('DEFAULT_SMS_PROVIDER', 'netgsm'),
    'default_email_provider' => env('DEFAULT_EMAIL_PROVIDER', 'sendgrid'),
    'sms_unicode' => false,
    'email_encoding' => 'UTF-8',
];
