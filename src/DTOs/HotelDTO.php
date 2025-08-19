<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class HotelDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public string $id = '';

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('name')]
    public string $name = '';

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('description')]
    public ?string $description = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('address')]
    public ?string $address = null;

    #[Serializer\Type('int')]
    #[Serializer\SerializedName('stars')]
    public ?int $stars = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('region')]
    public ?string $region = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('city')]
    public ?string $city = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('status')]
    public ?string $status = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('type')]
    public ?string $type = null;

    #[Serializer\Type('array<string>')]
    #[Serializer\SerializedName('services')]
    public array $services = [];

    #[Serializer\Type('array<string>')]
    #[Serializer\SerializedName('images')]
    public array $images = [];

    #[Serializer\Type('float')]
    #[Serializer\SerializedName('rating')]
    public ?float $rating = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('website')]
    public ?string $website = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('phone')]
    public ?string $phone = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('email')]
    public ?string $email = null;
}
