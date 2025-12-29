<?php

namespace App\DTO;

use DateTimeImmutable;

readonly class WeatherDataDTO
{
    public string $weatherName;
    public string $weatherDescription;
    public string $icon;
    public float $temperature;
    public float $feelsLike;
    public float $windSpeed;
    public DateTimeImmutable $sunrise;
    public DateTimeImmutable $sunset;
    public DateTimeImmutable $measurementTime;

    public function __construct(
        string            $weatherName,
        string            $weatherDescription,
        string            $icon,
        float             $temperature,
        float             $feelsLike,
        float             $windSpeed,
        DateTimeImmutable $sunrise,
        DateTimeImmutable $sunset,
        DateTimeImmutable $measurementTime
    )
    {
        $this->weatherName = $weatherName;
        $this->weatherDescription = $weatherDescription;
        $this->icon = $icon;
        $this->temperature = $temperature;
        $this->feelsLike = $feelsLike;
        $this->windSpeed = $windSpeed;
        $this->sunrise = $sunrise;
        $this->sunset = $sunset;
        $this->measurementTime = $measurementTime;
    }

}
