<?php

namespace App\Service\City;

use App\DTO\CityDataDTO;
use App\Interface\City\CityApiAdapterInterface;

class CityGeocodingAdapter implements CityApiAdapterInterface
{

    public function adapt(array $data): CityDataDTO
    {
        return new CityDataDTO(
            $data['name'],
            $data['country'],
            $data['lat'],
            $data['lon']
        );
    }
}
