<?php

namespace Nakipelo\TourismApi\Tests\Unit;

use Nakipelo\TourismApi\Tests\TestCase;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\HotelDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;

class DTOsTest extends TestCase
{
    public function test_hotel_showcase_dto_structure()
    {
        $dto = new HotelShowcaseDTO();
        
        $this->assertIsArray($dto->data);
        $this->assertIsInt($dto->total);
        
        // Проверяем значения по умолчанию
        $this->assertEquals(0, $dto->total);
        $this->assertEmpty($dto->data);
    }

    public function test_hotel_dto_structure()
    {
        $dto = new HotelDTO();
        
        $this->assertIsString($dto->id);
        $this->assertIsString($dto->fullName);
        $this->assertIsArray($dto->addressList);
        
        // Проверяем значения по умолчанию
        $this->assertEquals('', $dto->id);
        $this->assertEquals('', $dto->fullName);
        $this->assertEmpty($dto->addressList);
        
        // Проверяем nullable поля
        $this->assertNull($dto->status);
        $this->assertNull($dto->region);
        $this->assertNull($dto->category);
        $this->assertNull($dto->hotelType);
        $this->assertNull($dto->serviceList);
        $this->assertNull($dto->photoId);
        $this->assertNull($dto->activationDateTime);
        $this->assertNull($dto->updated);
        $this->assertNull($dto->registerRecord);
        $this->assertNull($dto->registerRecordDate);
        $this->assertNull($dto->certificateBeginDate);
        $this->assertNull($dto->certificateEndDate);
        $this->assertNull($dto->ownerOgrn);
        $this->assertNull($dto->ownerName);
        $this->assertNull($dto->ownerInn);
        $this->assertNull($dto->isClassificationAvailable);
    }

    public function test_reference_data_dto_structure()
    {
        $dto = new ReferenceDataDTO();
        
        $this->assertIsArray($dto->data);
        $this->assertIsBool($dto->success);
        
        // Проверяем значения по умолчанию
        $this->assertEmpty($dto->data);
        $this->assertFalse($dto->success);
        $this->assertNull($dto->message);
    }

    public function test_reference_item_dto_structure()
    {
        $dto = new \Nakipelo\TourismApi\DTOs\ReferenceItemDTO();
        
        $this->assertIsString($dto->id);
        $this->assertIsString($dto->name);
        $this->assertIsBool($dto->active);
        
        // Проверяем значения по умолчанию
        $this->assertEquals('', $dto->id);
        $this->assertEquals('', $dto->name);
        $this->assertTrue($dto->active);
        
        // Проверяем nullable поля
        $this->assertNull($dto->code);
        $this->assertNull($dto->description);
    }
}
