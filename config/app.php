<?php

declare(strict_types=1);

return [
    'name'        => env('APP_NAME', 'Faith & Fitness Rally Lagos'),
    'env'         => env('APP_ENV', 'production'),
    'debug'       => (bool) env('APP_DEBUG', false),
    'url'         => env('APP_URL', 'http://localhost:8000'),
    'timezone'    => env('APP_TIMEZONE', 'Africa/Lagos'),
    'force_https' => (bool) env('FORCE_HTTPS', false),

    'session' => [
        'name'      => env('SESSION_NAME', 'faith_fitness_session'),
        'secure'    => (bool) env('SESSION_SECURE', false),
        'http_only' => (bool) env('SESSION_HTTP_ONLY', true),
        'same_site' => env('SESSION_SAME_SITE', 'Lax'),
    ],

    'contact' => [
        'phone'                    => env('CONTACT_PHONE'),
        'email'                    => env('CONTACT_EMAIL'),
        'admin_notification_email' => env('ADMIN_NOTIFICATION_EMAIL'),
        'whatsapp_group_url'       => env('WHATSAPP_GROUP_URL'),
        'whatsapp_support_number'  => env('WHATSAPP_SUPPORT_NUMBER'),
    ],

    'company' => [
        'name'        => env('COMPANY_NAME', 'TomNash Fitness Hub'),
        'reg_number'  => env('COMPANY_REG_NUMBER', '9578101'),
    ],

    'privacy' => [
        'version' => env('PRIVACY_POLICY_VERSION', '1.0'),
    ],

    'logging' => [
        'channel' => env('LOG_CHANNEL', 'file'),
        'level'   => env('LOG_LEVEL', 'debug'),
    ],
];
