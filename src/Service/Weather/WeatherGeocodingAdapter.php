<?php

namespace App\Service\Weather;

use App\DTO\WeatherDataDTO;
use App\Interface\Weather\WeatherApiAdapterInterface;
use DateTimeImmutable;

class WeatherGeocodingAdapter implements WeatherApiAdapterInterface
{

    public function adapt(array $data): WeatherDataDTO
    {
        return new WeatherDataDTO(
            $data['weather'][0]['main'],
            $data['weather'][0]['description'],
            $data['weather'][0]['icon'],
            $data['main']['temp'],
            $data['main']['feels_like'],
            $data['wind']['speed'],
            DateTimeImmutable::createFromFormat('U', $data['sys']['sunrise']),
            DateTimeImmutable::createFromFormat('U', $data['sys']['sunset']),
            DateTimeImmutable::createFromFormat('U', $data['dt']),
        );
    }
}
