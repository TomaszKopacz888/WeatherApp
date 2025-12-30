<?php

namespace App\Service\City;

use App\Entity\CityData;
use App\Exception\CityNotFoundException;
use App\Interface\City\CityApiAdapterInterface;
use App\Interface\City\CityApiClientInterface;
use App\Interface\City\CityRepositoryInterface;

class CityResolver
{
    private CityRepositoryInterface $cityRepository;
    private CityApiClientInterface $cityApiClient;
    private CityApiAdapterInterface $cityApiAdapter;

    public function __construct(CityApiClientInterface $cityApiClient, CityApiAdapterInterface $cityApiAdapter, CityRepositoryInterface $cityRepository)
    {
        $this->cityApiClient = $cityApiClient;
        $this->cityApiAdapter = $cityApiAdapter;
        $this->cityRepository = $cityRepository;
    }

    public function resolveOne(string $cityName): CityData
    {
        $cityData = $this->cityRepository->loadByCityName($cityName);
        if ($cityData) {
            return $cityData;
        }
        $cityDataArray = $this->cityApiClient->fetchCityByName($cityName);
        //TODO:: obsługa wyjątków api!!!
        if (sizeof($cityDataArray) == 0) throw new CityNotFoundException($cityName);
        $cityDataDTO = $this->cityApiAdapter->adapt($cityDataArray);
        $city = CityData::fromDTO($cityDataDTO);
        $this->cityRepository->save($city);
        return $city;
    }
    public function resolveAll(): array
    {
        $cities = $this->cityRepository->findAll();
        $citiesDataArray = [];
        foreach ($cities as $city) {
            $citiesDataArray[]=$this->resolveOne($city->getName());
        }
        return $citiesDataArray;
    }

}
