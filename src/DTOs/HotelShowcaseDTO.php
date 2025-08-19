<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class HotelShowcaseDTO
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\HotelDTO>')]
    #[Serializer\SerializedName('data')]
    public array $data = [];

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('total')]
    public int $total = 0;
}
