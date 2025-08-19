<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class Address
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public ?string $id = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
