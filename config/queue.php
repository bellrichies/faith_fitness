<?php

declare(strict_types=1);

return [
    'driver'       => env('QUEUE_DRIVER', 'database'),
    'max_attempts' => (int) env('QUEUE_MAX_ATTEMPTS', 3),
    'retry_after'  => (int) env('QUEUE_RETRY_AFTER', 90),
];
