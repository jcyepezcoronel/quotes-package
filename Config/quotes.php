<?php

return [
    'apiUrl' => env('QUOTES_API', 'https://dummyjson.com'),
    'rateLimit' => [
        'maxRequests' => env('QUOTES_LIMIT', 10),
        'windowSeconds' => env('QUOTES_WINDOW', 60),
    ],

    'cache' => [
        'key' => env('QUOTES_KEY', 'quotes_store'),
        'ttl' => env('QUOTES_TTL', 3600),
    ],
];