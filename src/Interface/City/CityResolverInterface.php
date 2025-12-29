<?php

namespace App\Interface\City;

use App\DTO\CityDataDTO;

interface CityResolverInterface
{
    public function resolve(string $city): CityDataDTO;
}
