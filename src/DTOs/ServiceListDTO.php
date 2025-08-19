<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class ServiceListDTO
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\ServiceDTO>')]
    #[Serializer\SerializedName('services')]
    public array $services = [];
}
