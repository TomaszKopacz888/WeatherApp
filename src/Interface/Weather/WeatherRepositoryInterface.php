<?php

namespace App\Interface\Weather;

use App\Entity\WeatherData;

interface WeatherRepositoryInterface
{
    /**
     * @return WeatherData[]
     */
    public function findLastByCity(string $city): ?WeatherData;

    public function save(WeatherData $weatherData): void;
}
