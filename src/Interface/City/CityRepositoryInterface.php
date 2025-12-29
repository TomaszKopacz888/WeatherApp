<?php

namespace App\Interface\City;

use App\Entity\CityData;

interface CityRepositoryInterface
{
    public function findByCityName(string $cityName): ?CityData;
    public function save(CityData $cityData): void;
}
