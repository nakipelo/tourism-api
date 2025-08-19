<?php

namespace Nakipelo\TourismApi\Tests\Feature;

use Orchestra\Testbench\TestCase;
use Nakipelo\TourismApi\TourismApiServiceProvider;
use Nakipelo\TourismApi\Services\TourismApiService;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;

class TourismApiTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [
            TourismApiServiceProvider::class,
        ];
    }

    public function test_service_can_be_resolved()
    {
        $service = app(TourismApiService::class);
        $this->assertInstanceOf(TourismApiService::class, $service);
    }

    public function test_hotel_showcase_dto_structure()
    {
        $dto = new HotelShowcaseDTO();
        $this->assertIsArray($dto->content);
        $this->assertIsInt($dto->totalElements);
        $this->assertIsInt($dto->totalPages);
    }

    public function test_reference_data_dto_structure()
    {
        $dto = new ReferenceDataDTO();
        $this->assertIsArray($dto->data);
        $this->assertIsBool($dto->success);
    }
}
