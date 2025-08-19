<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class HotelShowcase
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTO\Hotel>')]
    #[Serializer\SerializedName('data')]
    public array $data = [];

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('total')]
    public int $total = 0;
}
