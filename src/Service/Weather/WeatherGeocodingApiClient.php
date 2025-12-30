<?php

namespace App\Service\Weather;

use App\DTO\CityDataDTO;
use App\DTO\WeatherDataDTO;
use App\Interface\Weather\WeatherApiClientInterface;
use DateTimeImmutable;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherGeocodingApiClient implements WeatherApiClientInterface
{

    private HttpClientInterface $apiClient;
    private string $apiKey;

    public function __construct(HttpClientInterface $httpClient, string $apiKey)
    {
        $this->apiClient = $httpClient;
        $this->apiKey = $apiKey;
    }

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function fetchCurrentWeatherByCity(CityDataDTO $cityDataDTO): array
    {
        $response=$this->apiClient->request(
            'GET',
            'https://api.openweathermap.org/data/2.5/weather',
            [
               'query'=>[
                   'lat'=>$cityDataDTO->lat,
                   'lon'=>$cityDataDTO->lon,
                   'appid' => $this->apiKey,
               ]
            ]
        );
        return $response->toArray()??[];
    }

}
