<?php

declare(strict_types=1);

return [
    'api_key' => env('OMNIDER_API_KEY', ''),
    'base_uri' => env('OMNIDER_BASE_URI', 'https://rest.omnider.com'),
    'timeout' => (float) env('OMNIDER_TIMEOUT', 30),
];
