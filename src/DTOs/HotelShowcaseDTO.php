<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class HotelShowcaseDTO
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\HotelDTO>')]
    #[Serializer\SerializedName('content')]
    public array $content = [];

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('totalElements')]
    public int $totalElements = 0;

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('totalPages')]
    public int $totalPages = 0;

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('size')]
    public int $size = 0;

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('number')]
    public int $number = 0;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('first')]
    public bool $first = false;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('last')]
    public bool $last = false;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('empty')]
    public bool $empty = false;
}
