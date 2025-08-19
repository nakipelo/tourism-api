<?php

namespace Nakipelo\TourismApi\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\Response;
use JMS\Serializer\SerializerInterface;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\HotelDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;

class TourismApiService
{
    protected string $baseUrl;
    protected array $config;
    protected int $timeout;
    protected int $retryAttempts;
    protected string $userAgent;
    protected SerializerInterface $serializer;

    public function __construct(SerializerInterface $serializer)
    {
        $this->serializer = $serializer;
        $this->config = config('tourism-api');
        $this->baseUrl = $this->config['base_url'];
        $this->timeout = $this->config['timeout'];
        $this->retryAttempts = $this->config['retry_attempts'];
        $this->userAgent = $this->config['user_agent'];
    }

    /**
     * Get hotels showcase from the API
     */
    public function getHotelsShowcase(array $params = []): HotelShowcaseDTO
    {
        $cacheKey = 'tourism_api_hotels_showcase_' . md5(serialize($params));
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () use ($params) {
            $response = $this->makeRequest('hotels_showcase', $params);
            return $this->deserializeResponse($response, HotelShowcaseDTO::class);
        });
    }

    /**
     * Get hotel main info by ID
     */
    public function getHotelMain(string $hotelId): HotelDTO
    {
        $cacheKey = 'tourism_api_hotel_main_' . $hotelId;
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () use ($hotelId) {
            $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_main']);
            $response = $this->makeDirectRequest($endpoint);
            return $this->deserializeResponse($response, HotelDTO::class);
        });
    }

    /**
     * Get hotel additional info by ID
     */
    public function getHotelAdditionalInfo(string $hotelId): array
    {
        $cacheKey = 'tourism_api_hotel_additional_' . $hotelId;
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () use ($hotelId) {
            $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_additional_info']);
            $response = $this->makeDirectRequest($endpoint);
            return $this->parseResponse($response);
        });
    }

    /**
     * Get hotel drawer info by ID
     */
    public function getHotelDrawer(string $hotelId): array
    {
        $cacheKey = 'tourism_api_hotel_drawer_' . $hotelId;
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () use ($hotelId) {
            $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_drawer']);
            $response = $this->makeDirectRequest($endpoint);
            return $this->parseResponse($response);
        });
    }

    /**
     * Get regions reference data
     */
    public function getRegions(): ReferenceDataDTO
    {
        $cacheKey = 'tourism_api_regions';
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () {
            $response = $this->makeRequest('regions');
            return $this->deserializeResponse($response, ReferenceDataDTO::class);
        });
    }

    /**
     * Get hotel statuses reference data
     */
    public function getHotelStatuses(): ReferenceDataDTO
    {
        $cacheKey = 'tourism_api_hotel_statuses';
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () {
            $response = $this->makeRequest('hotel_statuses');
            return $this->deserializeResponse($response, ReferenceDataDTO::class);
        });
    }

    /**
     * Get hotel types reference data
     */
    public function getHotelTypes(): ReferenceDataDTO
    {
        $cacheKey = 'tourism_api_hotel_types';
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () {
            $response = $this->makeRequest('hotel_types');
            return $this->deserializeResponse($response, ReferenceDataDTO::class);
        });
    }

    /**
     * Get room categories reference data
     */
    public function getRoomCategories(): ReferenceDataDTO
    {
        $cacheKey = 'tourism_api_room_categories';
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () {
            $response = $this->makeRequest('room_categories');
            return $this->deserializeResponse($response, ReferenceDataDTO::class);
        });
    }

    /**
     * Get hotel services reference data
     */
    public function getHotelServices(): ReferenceDataDTO
    {
        $cacheKey = 'tourism_api_hotel_services';
        
        return Cache::remember($cacheKey, $this->config['cache_ttl'], function () {
            $response = $this->makeRequest('hotel_services');
            return $this->deserializeResponse($response, ReferenceDataDTO::class);
        });
    }

    /**
     * Make HTTP request to the API
     */
    protected function makeRequest(string $endpoint, array $params = []): Response
    {
        $url = $this->baseUrl . $this->config['endpoints'][$endpoint];
        
        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'User-Agent' => $this->userAgent,
                'Accept' => 'application/json',
            ])
            ->retry($this->retryAttempts, 1000)
            ->get($url, $params);

        return $response;
    }

    /**
     * Make direct HTTP request to specific URL
     */
    protected function makeDirectRequest(string $endpoint): Response
    {
        $url = $this->baseUrl . $endpoint;
        
        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'User-Agent' => $this->userAgent,
                'Accept' => 'application/json',
            ])
            ->retry($this->retryAttempts, 1000)
            ->get($url);

        return $response;
    }

    /**
     * Deserialize API response to DTO
     */
    protected function deserializeResponse(Response $response, string $dtoClass)
    {
        if ($response->successful()) {
            $data = $response->json();
            return $this->serializer->deserialize(
                json_encode($data),
                $dtoClass,
                'json'
            );
        }

        throw new \RuntimeException('API request failed: ' . $response->body());
    }

    /**
     * Parse API response
     */
    protected function parseResponse(Response $response): array
    {
        if ($response->successful()) {
            return [
                'success' => true,
                'data' => $response->json(),
                'status_code' => $response->status(),
            ];
        }

        return [
            'success' => false,
            'error' => $response->body(),
            'status_code' => $response->status(),
        ];
    }

    /**
     * Clear cache for specific endpoint
     */
    public function clearCache(string $endpoint): bool
    {
        $pattern = "tourism_api_{$endpoint}_*";
        return Cache::flush();
    }

    /**
     * Clear all API cache
     */
    public function clearAllCache(): bool
    {
        return Cache::flush();
    }
}
