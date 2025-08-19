<?php

namespace Nakipelo\TourismApi\Tests\Unit;

use Nakipelo\TourismApi\Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function test_config_file_exists()
    {
        $configPath = __DIR__ . '/../../config/tourism-api.php';
        $this->assertFileExists($configPath);
    }

    public function test_config_structure()
    {
        $config = require __DIR__ . '/../../config/tourism-api.php';
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('base_url', $config);
        $this->assertArrayHasKey('api_version', $config);
        $this->assertArrayHasKey('timeout', $config);
        $this->assertArrayHasKey('retry_attempts', $config);
        $this->assertArrayHasKey('user_agent', $config);
        $this->assertArrayHasKey('endpoints', $config);
    }

    public function test_endpoints_structure()
    {
        $config = require __DIR__ . '/../../config/tourism-api.php';
        
        $this->assertArrayHasKey('hotels_showcase', $config['endpoints']);
        $this->assertArrayHasKey('hotel_main', $config['endpoints']);
        $this->assertArrayHasKey('hotel_additional_info', $config['endpoints']);
        $this->assertArrayHasKey('hotel_drawer', $config['endpoints']);
        $this->assertArrayHasKey('regions', $config['endpoints']);
        $this->assertArrayHasKey('hotel_statuses', $config['endpoints']);
        $this->assertArrayHasKey('hotel_types', $config['endpoints']);
        $this->assertArrayHasKey('room_categories', $config['endpoints']);
        $this->assertArrayHasKey('hotel_services', $config['endpoints']);
    }

    public function test_base_url_format()
    {
        $config = require __DIR__ . '/../../config/tourism-api.php';
        
        $this->assertStringStartsWith('https://', $config['base_url']);
        $this->assertStringEndsWith('tourism.fsa.gov.ru', $config['base_url']);
    }
}
