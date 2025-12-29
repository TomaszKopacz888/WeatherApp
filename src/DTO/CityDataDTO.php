<?php

namespace App\DTO;

readonly class CityDataDTO
{
    public string $name;
    public string $country;
    public string $lat;
    public string $lon;

    public function __construct(string $name, string $country, string $lat, string $lon)
    {
        $this->name = $name;
        $this->country = $country;
        $this->lat = $lat;
        $this->lon = $lon;
    }

}
