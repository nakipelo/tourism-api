<?php

namespace Nakipelo\TourismApi\Services;

use Illuminate\Support\Facades\Http;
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
        $response = $this->makeRequest('hotels_showcase', $params);
        return $this->deserializeResponse($response, HotelShowcaseDTO::class);
    }

    /**
     * Get hotel main info by ID
     */
    public function getHotelMain(string $hotelId): HotelDTO
    {
        $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_main']);
        $response = $this->makeDirectRequest($endpoint);
        return $this->deserializeResponse($response, HotelDTO::class);
    }

    /**
     * Get hotel additional info by ID
     */
    public function getHotelAdditionalInfo(string $hotelId): array
    {
        $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_additional_info']);
        $response = $this->makeDirectRequest($endpoint);
        return $this->parseResponse($response);
    }

    /**
     * Get hotel drawer info by ID
     */
    public function getHotelDrawer(string $hotelId): array
    {
        $endpoint = str_replace('{id}', $hotelId, $this->config['endpoints']['hotel_drawer']);
        $response = $this->makeDirectRequest($endpoint);
        return $this->parseResponse($response);
    }

    /**
     * Get regions reference data
     */
    public function getRegions(): array
    {
        $response = $this->makeRequest('regions');
        if ($response->successful()) {
            return $response->json();
        }
        throw new \RuntimeException('API request failed: ' . $response->body());
    }

    /**
     * Get hotel statuses reference data
     */
    public function getHotelStatuses(): array
    {
        $response = $this->makeRequest('hotel_statuses');
        if ($response->successful()) {
            return $response->json();
        }
        throw new \RuntimeException('API request failed: ' . $response->body());
    }

    /**
     * Get hotel types reference data
     */
    public function getHotelTypes(): array
    {
        $response = $this->makeRequest('hotel_types');
        if ($response->successful()) {
            return $response->json();
        }
        throw new \RuntimeException('API request failed: ' . $response->body());
    }

    /**
     * Get room categories reference data
     */
    public function getRoomCategories(): array
    {
        $response = $this->makeRequest('room_categories');
        if ($response->successful()) {
            return $response->json();
        }
        throw new \RuntimeException('API request failed: ' . $response->body());
    }

    /**
     * Get hotel services reference data
     */
    public function getHotelServices(): array
    {
        $response = $this->makeRequest('hotel_services');
        if ($response->successful()) {
            return $response->json();
        }
        throw new \RuntimeException('API request failed: ' . $response->body());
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
            $data = $response->body();
            return $this->serializer->deserialize(
                $data,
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


}
