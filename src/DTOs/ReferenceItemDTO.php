<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class ReferenceItemDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('code')]
    public ?string $code = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public string $id = '';

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
