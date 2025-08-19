<?php

namespace Nakipelo\TourismApi\DTOs;

use JMS\Serializer\Annotation as Serializer;

class HotelDTO
{
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('id')]
    public string $id = '';

    #[Serializer\Type('Nakipelo\TourismApi\DTOs\StatusDTO')]
    #[Serializer\SerializedName('status')]
    public ?StatusDTO $status = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTOs\RegionDTO')]
    #[Serializer\SerializedName('region')]
    public ?RegionDTO $region = null;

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

    #[Serializer\Type('Nakipelo\TourismApi\DTOs\CategoryDTO')]
    #[Serializer\SerializedName('category')]
    public ?CategoryDTO $category = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('registerRecord')]
    public ?string $registerRecord = null;

    #[Serializer\Type('string')]
    #[Serializer\SerializedName('registerRecordDate')]
    public ?string $registerRecordDate = null;

    #[Serializer\Type('array<Nakipelo\TourismApi\DTOs\AddressDTO>')]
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

    #[Serializer\Type('Nakipelo\TourismApi\DTOs\ServiceListDTO')]
    #[Serializer\SerializedName('serviceList')]
    public ?ServiceListDTO $serviceList = null;

    #[Serializer\Type('Nakipelo\TourismApi\DTOs\HotelTypeDTO')]
    #[Serializer\SerializedName('hotelType')]
    public ?HotelTypeDTO $hotelType = null;

    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('isClassificationAvailable')]
    public ?bool $isClassificationAvailable = null;
}
