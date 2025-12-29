<?php

namespace App\Interface\Weather;

use App\DTO\WeatherDataDTO;

interface WeatherApiAdapterInterface
{
    public function adapt(array $data): WeatherDataDTO;
}
