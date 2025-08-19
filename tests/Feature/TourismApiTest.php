<?php

namespace YourVendor\TourismApi\Tests\Feature;

use Orchestra\Testbench\TestCase;
use YourVendor\TourismApi\TourismApiServiceProvider;

class TourismApiTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [
            TourismApiServiceProvider::class,
        ];
    }

    public function test_destinations_endpoint_returns_success()
    {
        $response = $this->get('/tourism/destinations');
        
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'message' => 'Destinations retrieved successfully'
        ]);
    }

    public function test_attractions_endpoint_returns_success()
    {
        $response = $this->get('/tourism/attractions');
        
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'message' => 'Attractions retrieved successfully'
        ]);
    }

    public function test_hotels_endpoint_returns_success()
    {
        $response = $this->get('/tourism/hotels');
        
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'message' => 'Hotels retrieved successfully'
        ]);
    }
}
