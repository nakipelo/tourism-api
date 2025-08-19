<?php

namespace Nakipelo\TourismApi\DTO;

use JMS\Serializer\Annotation as Serializer;

class Hotel
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public string $id = '';

    #[Serializer\Type('Nakipelo\TourismApi\DTO\Status')]
    #[Serializer\SerializedName('status')]
    public ?Status $status = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTO\Region')]
    #[Serializer\SerializedName('region')]
    public ?Region $region = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('activationDateTime')]
    public ?string $activationDateTime = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('updated')]
    public ?string $updated = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('fullName')]
    public ?string $fullName = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('shortName')]
    public ?string $shortName = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('photoId')]
    public ?string $photoId = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTO\Category')]
    #[Serializer\SerializedName('category')]
    public ?Category $category = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('registerRecord')]
    public ?string $registerRecord = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('registerRecordDate')]
    public ?string $registerRecordDate = null;

    #[Serializer\Type('array<Nakipelo\TourismApi\DTO\Address>')]
    #[Serializer\SerializedName('addressList')]
    public array $addressList = [];

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('certificateBeginDate')]
    public ?string $certificateBeginDate = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('certificateEndDate')]
    public ?string $certificateEndDate = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('ownerOgrn')]
    public ?string $ownerOgrn = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('ownerName')]
    public ?string $ownerName = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('ownerInn')]
    public ?string $ownerInn = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTO\ServiceList')]
    #[Serializer\SerializedName('serviceList')]
    public ?ServiceList $serviceList = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTO\HotelType')]
    #[Serializer\SerializedName('hotelType')]
    public ?HotelType $hotelType = null;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('isClassificationAvailable')]
    public ?bool $isClassificationAvailable = null;
}
