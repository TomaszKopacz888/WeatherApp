<?php

namespace App\Interface\Weather;

use App\DTO\CityDataDTO;
use App\DTO\WeatherDataDTO;
use DateTimeImmutable;

interface WeatherApiClientInterface
{
    public function fetchCurrentWeatherByCity(CityDataDTO $cityDataDTO): array;
}
