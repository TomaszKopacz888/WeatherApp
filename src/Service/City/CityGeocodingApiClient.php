<?php

namespace App\Service\City;

use App\Interface\City\CityApiClientInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CityGeocodingApiClient implements CityApiClientInterface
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
    public function fetchCityByName(string $name, string $country = 'PL'): array
    {
        $response = $this->apiClient->request(
            'GET',
            'https://api.openweathermap.org/geo/1.0/direct',
            [
                'query' => [
                    'q' => sprintf('%s,%s', $name, $country),
                    'limit' => 1,
                    'appid' => $this->apiKey,
                ]
            ]
        );

        return $response->toArray()[0] ?? [];
    }
}
