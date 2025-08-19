<?php

namespace Nakipelo\TourismApi\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Nakipelo\TourismApi\TourismApiServiceProvider;

/**
 * Базовый класс для тестирования пакета Tourism API
 * 
 * Использует Orchestra Testbench для создания минимального Laravel окружения
 * без необходимости установки пакета в реальное приложение
 */
abstract class TestCase extends Orchestra
{
    /**
     * Регистрируем провайдеры пакета для тестов
     */
    protected function getPackageProviders($app): array
    {
        return [
            TourismApiServiceProvider::class,
        ];
    }

    /**
     * Настройка окружения для тестов
     */
    protected function getEnvironmentSetUp($app): void
    {
        // Создаем конфигурацию для тестов
        $app['config']->set('tourism-api', [
            'base_url' => 'https://tourism.fsa.gov.ru',
            'api_version' => 'v1',
            'timeout' => 30,
            'retry_attempts' => 3,
            'user_agent' => 'TourismApi-Test/1.0',
            'endpoints' => [
                'hotels_showcase' => '/api/v1/resorts/hotels/showcase',
                'hotel_main' => '/api/v1/resorts/hotels/{id}/main',
                'hotel_additional_info' => '/api/v1/resorts/common/{id}/additional-info',
                'hotel_drawer' => '/api/v1/resorts/hotels/{id}/drawer',
                'regions' => '/api/v1/nsi/regions/get',
                'hotel_statuses' => '/api/v1/nsi/hotelStatus/get',
                'hotel_types' => '/api/v1/nsi/hotelTypes/get',
                'room_categories' => '/api/v1/nsi/roomCategory/get',
                'hotel_services' => '/api/v1/resorts/filter/services/hotelServices',
            ],
        ]);

        // Настройка базового пути для тестов
        $app['config']->set('app.debug', true);
        $app['config']->set('app.env', 'testing');
    }

    /**
     * Получить базовый путь для тестов
     */
    protected function getBasePath(): string
    {
        return __DIR__ . '/../vendor/orchestra/testbench-core/laravel';
    }

    /**
     * Создать экземпляр приложения для тестов
     */
    public function createApplication()
    {
        $app = parent::createApplication();
        
        // Дополнительная настройка для тестов
        $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
        
        return $app;
    }

    /**
     * Вспомогательный метод для создания мока HTTP клиента
     */
    protected function mockHttpClient()
    {
        // Здесь можно добавить моки для HTTP клиента если нужно
        // для изоляции тестов от внешних API
    }

    /**
     * Вспомогательный метод для создания тестовых данных
     */
    protected function createTestData(): array
    {
        return [
            'hotel_id' => 'test-hotel-id-123',
            'page' => 0,
            'limit' => 10,
        ];
    }
}