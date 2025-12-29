<?php

namespace App\Interface\City;

interface CityApiClientInterface
{
    public function fetchCityByName(string $name, string $country): array;
}
