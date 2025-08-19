<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class ReferenceDataDTO
{
    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\ReferenceItemDTO>')]
    #[Serializer\SerializedName('data')]
    public array $data = [];

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('success')]
    public bool $success = false;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('message')]
    public ?string $message = null;
}

class ReferenceItemDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public string $id = '';

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('code')]
    public ?string $code = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('description')]
    public ?string $description = null;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('active')]
    public bool $active = true;
}
