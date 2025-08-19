<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class ReferenceItem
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
