<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tourism API Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure the tourism API package settings.
    |
    */

    'api_version' => env('TOURISM_API_VERSION', 'v1'),
    
    'rate_limit' => env('TOURISM_API_RATE_LIMIT', 60),
    
    'cache_ttl' => env('TOURISM_API_CACHE_TTL', 3600),
    
    'default_locale' => env('TOURISM_API_LOCALE', 'en'),
    
    'supported_locales' => ['en', 'ru', 'es', 'fr', 'de'],
    
    'pagination' => [
        'per_page' => env('TOURISM_API_PER_PAGE', 15),
        'max_per_page' => env('TOURISM_API_MAX_PER_PAGE', 100),
    ],
];
