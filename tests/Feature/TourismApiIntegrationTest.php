<?php

namespace Nakipelo\TourismApi\Tests\Feature;

use Nakipelo\TourismApi\Tests\TestCase;
use Nakipelo\TourismApi\Services\TourismApiService;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\HotelDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;
use JMS\Serializer\SerializerBuilder;
use JMS\Serializer\SerializerInterface;

/**
 * Интеграционные тесты для TourismApiService с реальным API
 * 
 * ВАЖНО: Эти тесты работают с реальным API tourism.fsa.gov.ru
 * Они могут быть медленными и зависят от доступности внешнего сервиса
 * 
 * Для запуска только интеграционных тестов используйте:
 * ./vendor/bin/phpunit tests/Feature/
 * 
 * Для пропуска интеграционных тестов установите переменную окружения:
 * SKIP_INTEGRATION_TESTS=true
 */
class TourismApiIntegrationTest extends TestCase
{
    private TourismApiService $service;
    private SerializerInterface $serializer;
    private array $config;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Пропускаем тесты, если установлена переменная окружения
        if (getenv('SKIP_INTEGRATION_TESTS') === 'true') {
            $this->markTestSkipped('Integration tests are disabled via SKIP_INTEGRATION_TESTS environment variable');
        }
        
        // Создаем настоящий JMS Serializer
        $this->serializer = SerializerBuilder::create()->build();
        
        // Загружаем конфигурацию из файла
        $this->config = require __DIR__ . '/../../config/tourism-api.php';
        
        // Создаем сервис с реальной конфигурацией
        $this->service = $this->createServiceWithRealConfig();
    }

    /**
     * Создает сервис с реальной конфигурацией
     */
    private function createServiceWithRealConfig(): TourismApiService
    {
        // Используем рефлексию для установки конфигурации
        $service = new TourismApiService($this->serializer);
        
        $reflection = new \ReflectionClass($service);
        
        // Устанавливаем конфигурацию
        $configProperty = $reflection->getProperty('config');
        $configProperty->setAccessible(true);
        $configProperty->setValue($service, $this->config);
        
        // Устанавливаем остальные свойства
        $baseUrlProperty = $reflection->getProperty('baseUrl');
        $baseUrlProperty->setAccessible(true);
        $baseUrlProperty->setValue($service, $this->config['base_url']);
        
        $timeoutProperty = $reflection->getProperty('timeout');
        $timeoutProperty->setAccessible(true);
        $timeoutProperty->setValue($service, $this->config['timeout']);
        
        $retryAttemptsProperty = $reflection->getProperty('retryAttempts');
        $retryAttemptsProperty->setAccessible(true);
        $retryAttemptsProperty->setValue($service, $this->config['retry_attempts']);
        
        $userAgentProperty = $reflection->getProperty('userAgent');
        $userAgentProperty->setAccessible(true);
        $userAgentProperty->setValue($service, $this->config['user_agent']);
        
        return $service;
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotels_showcase_returns_valid_data()
    {
        // Act
        $result = $this->service->getHotelsShowcase(['page' => 0, 'limit' => 5]);
        
        // Assert
        $this->assertInstanceOf(HotelShowcaseDTO::class, $result);
        $this->assertIsArray($result->content);
        $this->assertIsInt($result->totalElements);
        $this->assertIsInt($result->totalPages);
        $this->assertIsInt($result->size);
        $this->assertIsInt($result->number);
        $this->assertIsBool($result->first);
        $this->assertIsBool($result->last);
        $this->assertIsBool($result->empty);
        
        // Проверяем, что получили данные
        $this->assertGreaterThanOrEqual(0, $result->totalElements);
        
        // Если есть отели, проверяем структуру первого
        if (!empty($result->content)) {
            $firstHotel = $result->content[0];
            $this->assertInstanceOf(\Nakipelo\TourismApi\DTOs\HotelDTO::class, $firstHotel);
        }
        
        echo "\n✅ Hotels Showcase: Получено {$result->totalElements} отелей, страница {$result->number}/{$result->totalPages}";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotels_showcase_with_pagination()
    {
        // Act - тестируем с разными параметрами пагинации
        $firstPage = $this->service->getHotelsShowcase(['page' => 0, 'limit' => 3]);
        $secondPage = $this->service->getHotelsShowcase(['page' => 1, 'limit' => 3]);
        
        // Assert
        $this->assertInstanceOf(HotelShowcaseDTO::class, $firstPage);
        $this->assertInstanceOf(HotelShowcaseDTO::class, $secondPage);
        
        // Проверяем, что пагинация работает
        $this->assertEquals(0, $firstPage->number);
        $this->assertEquals(1, $secondPage->number);
        $this->assertEquals(3, $firstPage->size);
        $this->assertEquals(3, $secondPage->size);
        
        // Первая страница должна быть помечена как первая
        $this->assertTrue($firstPage->first);
        $this->assertFalse($secondPage->first);
        
        echo "\n✅ Pagination: Страница 1 - {$firstPage->size} отелей, Страница 2 - {$secondPage->size} отелей";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_regions_returns_valid_data()
    {
        // Act
        $result = $this->service->getRegions();
        
        // Assert
        $this->assertInstanceOf(ReferenceDataDTO::class, $result);
        $this->assertIsArray($result->data);
        $this->assertIsBool($result->success);
        
        // Проверяем, что получили успешный ответ
        $this->assertTrue($result->success);
        $this->assertNotEmpty($result->data);
        
        // Проверяем структуру первого элемента
        if (!empty($result->data)) {
            $firstRegion = $result->data[0];
            $this->assertInstanceOf(\Nakipelo\TourismApi\DTOs\ReferenceItemDTO::class, $firstRegion);
            $this->assertNotEmpty($firstRegion->id);
            $this->assertNotEmpty($firstRegion->name);
        }
        
        echo "\n✅ Regions: Получено " . count($result->data) . " регионов";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_statuses_returns_valid_data()
    {
        // Act
        $result = $this->service->getHotelStatuses();
        
        // Assert
        $this->assertInstanceOf(ReferenceDataDTO::class, $result);
        $this->assertIsArray($result->data);
        $this->assertIsBool($result->success);
        
        // Проверяем, что получили успешный ответ
        $this->assertTrue($result->success);
        $this->assertNotEmpty($result->data);
        
        echo "\n✅ Hotel Statuses: Получено " . count($result->data) . " статусов отелей";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_types_returns_valid_data()
    {
        // Act
        $result = $this->service->getHotelTypes();
        
        // Assert
        $this->assertInstanceOf(ReferenceDataDTO::class, $result);
        $this->assertIsArray($result->data);
        $this->assertIsBool($result->success);
        
        // Проверяем, что получили успешный ответ
        $this->assertTrue($result->success);
        $this->assertNotEmpty($result->data);
        
        echo "\n✅ Hotel Types: Получено " . count($result->data) . " типов отелей";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_room_categories_returns_valid_data()
    {
        // Act
        $result = $this->service->getRoomCategories();
        
        // Assert
        $this->assertInstanceOf(ReferenceDataDTO::class, $result);
        $this->assertIsArray($result->data);
        $this->assertIsBool($result->success);
        
        // Проверяем, что получили успешный ответ
        $this->assertTrue($result->success);
        $this->assertNotEmpty($result->data);
        
        echo "\n✅ Room Categories: Получено " . count($result->data) . " категорий номеров";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_services_returns_valid_data()
    {
        // Act
        $result = $this->service->getHotelServices();
        
        // Assert
        $this->assertInstanceOf(ReferenceDataDTO::class, $result);
        $this->assertIsArray($result->data);
        $this->assertIsBool($result->success);
        
        // Проверяем, что получили успешный ответ
        $this->assertTrue($result->success);
        $this->assertNotEmpty($result->data);
        
        echo "\n✅ Hotel Services: Получено " . count($result->data) . " услуг отелей";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_main_with_real_hotel_id()
    {
        // Сначала получаем список отелей, чтобы взять реальный ID
        $hotelsShowcase = $this->service->getHotelsShowcase(['page' => 0, 'limit' => 1]);
        
        if (empty($hotelsShowcase->content)) {
            $this->markTestSkipped('Нет доступных отелей для тестирования');
        }
        
        $firstHotel = $hotelsShowcase->content[0];
        $hotelId = $firstHotel->id;
        
        // Act
        $result = $this->service->getHotelMain($hotelId);
        
        // Assert
        $this->assertInstanceOf(HotelDTO::class, $result);
        $this->assertNotEmpty($result->id);
        $this->assertNotEmpty($result->name);
        
        echo "\n✅ Hotel Main Info: Получена информация об отеле ID: {$result->id}, Название: {$result->name}";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_additional_info_with_real_hotel_id()
    {
        // Сначала получаем список отелей, чтобы взять реальный ID
        $hotelsShowcase = $this->service->getHotelsShowcase(['page' => 0, 'limit' => 1]);
        
        if (empty($hotelsShowcase->content)) {
            $this->markTestSkipped('Нет доступных отелей для тестирования');
        }
        
        $firstHotel = $hotelsShowcase->content[0];
        $hotelId = $firstHotel->id;
        
        // Act
        $result = $this->service->getHotelAdditionalInfo($hotelId);
        
        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('status_code', $result);
        
        $this->assertTrue($result['success']);
        $this->assertEquals(200, $result['status_code']);
        
        echo "\n✅ Hotel Additional Info: Получена дополнительная информация об отеле ID: {$hotelId}";
    }

    /**
     * @group integration
     * @group slow
     */
    public function test_get_hotel_drawer_with_real_hotel_id()
    {
        // Сначала получаем список отелей, чтобы взять реальный ID
        $hotelsShowcase = $this->service->getHotelsShowcase(['page' => 0, 'limit' => 1]);
        
        if (empty($hotelsShowcase->content)) {
            $this->markTestSkipped('Нет доступных отелей для тестирования');
        }
        
        $firstHotel = $hotelsShowcase->content[0];
        $hotelId = $firstHotel->id;
        
        // Act
        $result = $this->service->getHotelDrawer($hotelId);
        
        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('status_code', $result);
        
        $this->assertTrue($result['success']);
        $this->assertEquals(200, $result['status_code']);
        
        echo "\n✅ Hotel Drawer: Получена drawer информация об отеле ID: {$hotelId}";
    }

    /**
     * @group integration
     * @group error-handling
     */
    public function test_api_handles_invalid_hotel_id_gracefully()
    {
        $invalidHotelId = 'invalid-hotel-id-that-does-not-exist';
        
        // Тестируем обработку ошибок
        try {
            $result = $this->service->getHotelMain($invalidHotelId);
            $this->fail('Ожидалось исключение для несуществующего ID отеля');
        } catch (\RuntimeException $e) {
            // Проверяем, что получили правильное исключение
            $this->assertStringContains('API request failed', $e->getMessage());
            echo "\n✅ Error Handling: Корректно обработана ошибка для несуществующего ID отеля";
        }
    }

    /**
     * @group integration
     * @group performance
     */
    public function test_api_response_time_is_reasonable()
    {
        $maxResponseTime = 10; // секунд
        
        $startTime = microtime(true);
        
        // Act
        $this->service->getRegions();
        
        $endTime = microtime(true);
        $responseTime = $endTime - $startTime;
        
        // Assert
        $this->assertLessThan($maxResponseTime, $responseTime, 
            "API response time ({$responseTime}s) should be less than {$maxResponseTime}s");
        
        echo "\n✅ Performance: Время ответа API: " . round($responseTime, 2) . " секунд";
    }

    /**
     * Вывод информации о тестируемом API
     */
    public static function setUpBeforeClass(): void
    {
        echo "\n";
        echo "🚀 Запуск интеграционных тестов с реальным API tourism.fsa.gov.ru\n";
        echo "⚠️  Эти тесты зависят от доступности внешнего сервиса\n";
        echo "💡 Для пропуска установите SKIP_INTEGRATION_TESTS=true\n";
        echo "=" . str_repeat("=", 60) . "\n";
    }

    /**
     * Завершающая информация
     */
    public static function tearDownAfterClass(): void
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "✅ Интеграционные тесты завершены\n";
    }
}
