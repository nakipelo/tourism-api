<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class AddressDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public ?string $id = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
