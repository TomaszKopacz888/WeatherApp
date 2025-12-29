<?php

namespace App\Service\City;

use App\DTO\CityDataDTO;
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

    public function resolve(string $cityName): CityDataDTO
    {
        $cityData = $this->cityRepository->findByCityName($cityName);
        if ($cityData) {
            return $cityData->toDTO();
        }
        $cityDataArray = $this->cityApiClient->fetchCityByName($cityName);
        //TODO:: obsługa wyjątków api!!!
        if (sizeof($cityDataArray) == 0) throw new CityNotFoundException($cityName);
        $cityDataDTO = $this->cityApiAdapter->adapt($cityDataArray);
        $this->cityRepository->save(CityData::fromDTO($cityDataDTO));
        return $cityDataDTO;
    }

}
