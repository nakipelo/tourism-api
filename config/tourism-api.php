<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Russian Tourism API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for tourism.fsa.gov.ru API integration.
    |
    */

    'base_url' => env('TOURISM_API_BASE_URL', 'https://tourism.fsa.gov.ru'),
    
    'api_version' => env('TOURISM_API_VERSION', 'v1'),
    
    'timeout' => env('TOURISM_API_TIMEOUT', 30),
    
    'retry_attempts' => env('TOURISM_API_RETRY_ATTEMPTS', 3),
    
    'cache_ttl' => env('TOURISM_API_CACHE_TTL', 3600),
    
    'user_agent' => env('TOURISM_API_USER_AGENT', 'Nakipelo-Tourism-API/1.0'),
    
    'endpoints' => [
        // Hotels endpoints
        'hotels_showcase' => '/api/v1/resorts/hotels/showcase',
        'hotel_main' => '/api/v1/resorts/hotels/{id}/main',
        'hotel_additional_info' => '/api/v1/resorts/common/{id}/additional-info',
        'hotel_drawer' => '/api/v1/resorts/hotels/{id}/drawer',
        
        // Reference data endpoints
        'regions' => '/api/v1/nsi/regions/get',
        'hotel_statuses' => '/api/v1/nsi/hotelStatus/get',
        'hotel_types' => '/api/v1/nsi/hotelTypes/get',
        'room_categories' => '/api/v1/nsi/roomCategory/get',
        'room_categories_additional' => '/api/v1/nsi/roomCategoryAdditional/get',
        'assessment_status_types' => '/api/v1/nsi/assessmentStatusType/get',
        'hotel_services' => '/api/v1/resorts/filter/services/hotelServices',
    ],
];
