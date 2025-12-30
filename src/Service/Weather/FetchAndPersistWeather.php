<?php

namespace App\Service\Weather;

use App\DTO\CityDataDTO;
use App\DTO\WeatherDataDTO;
use App\Entity\WeatherData;
use App\Interface\City\CityRepositoryInterface;
use App\Interface\Weather\WeatherApiAdapterInterface;
use App\Interface\Weather\WeatherApiClientInterface;
use App\Interface\Weather\WeatherRepositoryInterface;

class FetchAndPersistWeather
{
    private WeatherRepositoryInterface $weatherRepository;
    private CityRepositoryInterface $cityRepository;
    private WeatherApiAdapterInterface $adapter;
    private WeatherApiClientInterface $client;

    public function __construct(WeatherRepositoryInterface $weatherRepository,
                                WeatherApiAdapterInterface $adapter,
                                WeatherApiClientInterface  $client,
                                CityRepositoryInterface    $cityRepository
    )
    {
        $this->weatherRepository = $weatherRepository;
        $this->adapter = $adapter;
        $this->client = $client;
        $this->cityRepository = $cityRepository;
    }

    public function execute(CityDataDTO $cityDTO): WeatherDataDTO
    {
        $weatherDataArray = $this->client->fetchCurrentWeatherByCity($cityDTO);
        $weatherDTO = $this->adapter->adapt($weatherDataArray);
        $city = $this->cityRepository->loadByCityName($cityDTO->name);
        $weather = WeatherData::fromDTO($weatherDTO, $city);
        $this->weatherRepository->save($weather);
        return $weatherDTO;
    }

}
