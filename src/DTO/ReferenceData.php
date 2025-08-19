<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class ReferenceData
{
    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('success')]
    public bool $success = false;

    #[Serializer\Type('array')]
    #[Serializer\SerializedName('data')]
    public array $data = [];

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('message')]
    public ?string $message = null;
}
