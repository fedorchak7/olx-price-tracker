<?php

declare(strict_types=1);

return [

    'schedule_cron' => env('OLX_SCHEDULE_CRON', '0 * * * *'),

    'request' => [
        'timeout' => (int) env('OLX_TIMEOUT', 15),
        'connect_timeout' => (int) env('OLX_CONNECT_TIMEOUT', 10),
        'retries' => (int) env('OLX_RETRIES', 2),
        'retry_delay_ms' => (int) env('OLX_RETRY_DELAY', 1000),
        'min_body_bytes' => (int) env('OLX_MIN_BODY_BYTES', 1000),
    ],

    'user_agents' => [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
    ],

];
