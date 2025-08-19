<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class RegionsDTO
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\ReferenceItemDTO>')]
    public array $regions = [];
}
