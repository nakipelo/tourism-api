<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class HotelType
{
    #[Serializer\Type('int')]
    #[Serializer\SerializedName('id')]
    public int $id = 0;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
