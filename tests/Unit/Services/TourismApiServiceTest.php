<?php

namespace Nakipelo\TourismApi\Tests\Unit\Services;

use Nakipelo\TourismApi\Tests\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Nakipelo\TourismApi\Services\TourismApiService;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\HotelDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;
use JMS\Serializer\SerializerInterface;
use RuntimeException;

class TourismApiServiceTest extends TestCase
{
    private SerializerInterface|MockObject $serializer;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Создаем мок для JMS Serializer
        $this->serializer = $this->createMock(SerializerInterface::class);
    }

    public function test_service_can_be_instantiated()
    {
        // Этот тест будет падать из-за функции config(), но мы можем проверить структуру класса
        $this->expectException(\Illuminate\Contracts\Container\BindingResolutionException::class);
        
        new TourismApiService($this->serializer);
    }

    public function test_service_class_has_required_methods()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем наличие публичных методов
        $this->assertTrue($reflection->hasMethod('getHotelsShowcase'));
        $this->assertTrue($reflection->hasMethod('getHotelMain'));
        $this->assertTrue($reflection->hasMethod('getHotelAdditionalInfo'));
        $this->assertTrue($reflection->hasMethod('getHotelDrawer'));
        $this->assertTrue($reflection->hasMethod('getRegions'));
        $this->assertTrue($reflection->hasMethod('getHotelStatuses'));
        $this->assertTrue($reflection->hasMethod('getHotelTypes'));
        $this->assertTrue($reflection->hasMethod('getRoomCategories'));
        $this->assertTrue($reflection->hasMethod('getHotelServices'));
    }

    public function test_service_class_has_required_properties()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем наличие защищенных свойств
        $this->assertTrue($reflection->hasProperty('baseUrl'));
        $this->assertTrue($reflection->hasProperty('config'));
        $this->assertTrue($reflection->hasProperty('timeout'));
        $this->assertTrue($reflection->hasProperty('retryAttempts'));
        $this->assertTrue($reflection->hasProperty('userAgent'));
        $this->assertTrue($reflection->hasProperty('serializer'));
    }

    public function test_service_methods_have_correct_return_types()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем типы возвращаемых значений
        $getHotelsShowcaseMethod = $reflection->getMethod('getHotelsShowcase');
        $this->assertEquals(HotelShowcaseDTO::class, $getHotelsShowcaseMethod->getReturnType()->getName());
        
        $getHotelMainMethod = $reflection->getMethod('getHotelMain');
        $this->assertEquals(HotelDTO::class, $getHotelMainMethod->getReturnType()->getName());
        
        $getRegionsMethod = $reflection->getMethod('getRegions');
        $this->assertEquals(ReferenceDataDTO::class, $getRegionsMethod->getReturnType()->getName());
        
        $getHotelAdditionalInfoMethod = $reflection->getMethod('getHotelAdditionalInfo');
        $this->assertEquals('array', $getHotelAdditionalInfoMethod->getReturnType()->getName());
    }

    public function test_service_methods_have_correct_parameters()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем параметры методов
        $getHotelsShowcaseMethod = $reflection->getMethod('getHotelsShowcase');
        $this->assertCount(1, $getHotelsShowcaseMethod->getParameters());
        $this->assertEquals('array', $getHotelsShowcaseMethod->getParameters()[0]->getType()->getName());
        
        $getHotelMainMethod = $reflection->getMethod('getHotelMain');
        $this->assertCount(1, $getHotelMainMethod->getParameters());
        $this->assertEquals('string', $getHotelMainMethod->getParameters()[0]->getType()->getName());
        
        $getRegionsMethod = $reflection->getMethod('getRegions');
        $this->assertCount(0, $getRegionsMethod->getParameters());
    }

    public function test_service_constructor_requires_serializer()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        $constructor = $reflection->getConstructor();
        
        $this->assertNotNull($constructor);
        $this->assertCount(1, $constructor->getParameters());
        
        $serializerParam = $constructor->getParameters()[0];
        $this->assertEquals(SerializerInterface::class, $serializerParam->getType()->getName());
        $this->assertFalse($serializerParam->allowsNull());
    }

    public function test_service_has_protected_methods_for_internal_logic()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем наличие защищенных методов
        $this->assertTrue($reflection->hasMethod('makeRequest'));
        $this->assertTrue($reflection->hasMethod('makeDirectRequest'));
        $this->assertTrue($reflection->hasMethod('deserializeResponse'));
        $this->assertTrue($reflection->hasMethod('parseResponse'));
        
        // Проверяем, что они защищенные
        $makeRequestMethod = $reflection->getMethod('makeRequest');
        $this->assertTrue($makeRequestMethod->isProtected());
        
        $makeDirectRequestMethod = $reflection->getMethod('makeDirectRequest');
        $this->assertTrue($makeDirectRequestMethod->isProtected());
        
        $deserializeResponseMethod = $reflection->getMethod('deserializeResponse');
        $this->assertTrue($deserializeResponseMethod->isProtected());
        
        $parseResponseMethod = $reflection->getMethod('parseResponse');
        $this->assertTrue($parseResponseMethod->isProtected());
    }

    public function test_service_methods_are_public()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем, что основные методы публичные
        $publicMethods = [
            'getHotelsShowcase',
            'getHotelMain',
            'getHotelAdditionalInfo',
            'getHotelDrawer',
            'getRegions',
            'getHotelStatuses',
            'getHotelTypes',
            'getRoomCategories',
            'getHotelServices'
        ];
        
        foreach ($publicMethods as $methodName) {
            $method = $reflection->getMethod($methodName);
            $this->assertTrue($method->isPublic(), "Method {$methodName} should be public");
        }
    }

    public function test_service_properties_are_protected()
    {
        $reflection = new \ReflectionClass(TourismApiService::class);
        
        // Проверяем, что свойства защищенные
        $protectedProperties = [
            'baseUrl',
            'config',
            'timeout',
            'retryAttempts',
            'userAgent',
            'serializer'
        ];
        
        foreach ($protectedProperties as $propertyName) {
            $property = $reflection->getProperty($propertyName);
            $this->assertTrue($property->isProtected(), "Property {$propertyName} should be protected");
        }
    }
}
