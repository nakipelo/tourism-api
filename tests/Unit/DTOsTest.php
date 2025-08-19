<?php

namespace Nakipelo\TourismApi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Nakipelo\TourismApi\DTOs\HotelShowcaseDTO;
use Nakipelo\TourismApi\DTOs\HotelDTO;
use Nakipelo\TourismApi\DTOs\ReferenceDataDTO;

class DTOsTest extends TestCase
{
    public function test_hotel_showcase_dto_structure()
    {
        $dto = new HotelShowcaseDTO();
        
        $this->assertIsArray($dto->content);
        $this->assertIsInt($dto->totalElements);
        $this->assertIsInt($dto->totalPages);
        $this->assertIsInt($dto->size);
        $this->assertIsInt($dto->number);
        $this->assertIsBool($dto->first);
        $this->assertIsBool($dto->last);
        $this->assertIsBool($dto->empty);
        
        // Проверяем значения по умолчанию
        $this->assertEquals(0, $dto->totalElements);
        $this->assertEquals(0, $dto->totalPages);
        $this->assertEquals(0, $dto->size);
        $this->assertEquals(0, $dto->number);
        $this->assertFalse($dto->first);
        $this->assertFalse($dto->last);
        $this->assertFalse($dto->empty);
    }

    public function test_hotel_dto_structure()
    {
        $dto = new HotelDTO();
        
        $this->assertIsString($dto->id);
        $this->assertIsString($dto->name);
        $this->assertIsArray($dto->services);
        $this->assertIsArray($dto->images);
        
        // Проверяем значения по умолчанию
        $this->assertEquals('', $dto->id);
        $this->assertEquals('', $dto->name);
        $this->assertEmpty($dto->services);
        $this->assertEmpty($dto->images);
        
        // Проверяем nullable поля
        $this->assertNull($dto->description);
        $this->assertNull($dto->address);
        $this->assertNull($dto->stars);
        $this->assertNull($dto->region);
        $this->assertNull($dto->city);
        $this->assertNull($dto->status);
        $this->assertNull($dto->type);
        $this->assertNull($dto->rating);
        $this->assertNull($dto->website);
        $this->assertNull($dto->phone);
        $this->assertNull($dto->email);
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
