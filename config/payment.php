<?php

declare(strict_types=1);

return [
    'default' => env('PAYMENT_GATEWAY', 'paystack'),

    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        // Paystack signs webhooks with the SECRET KEY (HMAC-SHA512). Default to it
        // when PAYSTACK_WEBHOOK_SECRET is not explicitly provided.
        'webhook_secret' => env('PAYSTACK_WEBHOOK_SECRET') ?: env('PAYSTACK_SECRET_KEY'),
        'base_url'       => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
        'timeout'        => 30,
    ],

    'flutterwave' => [
        'public_key'     => env('FLUTTERWAVE_PUBLIC_KEY'),
        'secret_key'     => env('FLUTTERWAVE_SECRET_KEY'),
        'webhook_secret' => env('FLUTTERWAVE_WEBHOOK_SECRET'),
        'base_url'       => env('FLUTTERWAVE_BASE_URL', 'https://api.flutterwave.com/v3'),
        'timeout'        => 30,
    ],
];
