<?php

namespace App\Interface\City;

use App\DTO\CityDataDTO;

interface CityApiAdapterInterface
{
    public function adapt(array $data): CityDataDTO;
}
