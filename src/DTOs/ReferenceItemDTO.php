<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class ReferenceItemDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('code')]
    public string $code = '';

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('id')]
    public int $id = 0;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
