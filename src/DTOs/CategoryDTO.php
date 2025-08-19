<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class CategoryDTO
{
    #[Serializer\Type('int')]
    #[Serializer\SerializedName('id')]
    public int $id = 0;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';
}
