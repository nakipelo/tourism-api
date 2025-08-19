<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class ServiceList
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTO\Service>')]
    #[Serializer\SerializedName('services')]
    public array $services = [];
}
