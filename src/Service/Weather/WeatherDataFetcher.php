<?php

namespace App\Service\Weather;

use App\Entity\CityData;
use App\Entity\WeatherData;
use App\Interface\Weather\WeatherRepositoryInterface;

class WeatherDataFetcher
{
    private FetchAndPersistWeather $fetchAndPersistWeather;
    private WeatherRepositoryInterface $weatherRepository;

    public function __construct(FetchAndPersistWeather $fetchAndPersistWeather, WeatherRepositoryInterface $weatherRepository)
    {
        $this->fetchAndPersistWeather = $fetchAndPersistWeather;
        $this->weatherRepository = $weatherRepository;
    }

    public function fetchWeatherData(CityData $city): WeatherData
    {
        $last = $this->weatherRepository->findLastByCity($city->getName());
        if ($this->shouldFetchNewData($last)) {
            $dto = $this->fetchAndPersistWeather->execute($city->toDTO());
            return WeatherData::fromDTO($dto, $city);
        }
        return $last;
    }

    private function shouldFetchNewData(?WeatherData $last): bool
    {
        if ($last === null) {
            return true;
        }

        $threshold = new \DateTimeImmutable('-10 minutes');

        return $last->getMeasurementTime() < $threshold;
    }
}
