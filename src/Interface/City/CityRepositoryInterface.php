<?php

namespace App\Interface\City;

use App\Entity\CityData;

interface CityRepositoryInterface
{
    public function loadByCityName(string $cityName): ?CityData;

    /**
     * @return CityData[]
     */
    public function loadAll(): array;
    public function save(CityData $cityData): void;
}
