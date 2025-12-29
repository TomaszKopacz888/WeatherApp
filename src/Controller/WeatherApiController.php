<?php

namespace App\Controller;

use App\Service\City\CityResolver;
use App\Service\Weather\WeatherDataFetcher;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class WeatherApiController extends AbstractController
{
    private CityResolver $cityResolver;
    private WeatherDataFetcher $weatherDataFetcher;

    public function __construct(CityResolver $cityResolver, WeatherDataFetcher $weatherDataFetcher){
        $this->cityResolver = $cityResolver;
        $this->weatherDataFetcher = $weatherDataFetcher;
    }
    #[Route('/weather/{city}', name: 'weather', methods: ['GET'])]
    public function getCurrentWeather(string $city): JsonResponse
    {
        try {
            $city = $this->cityResolver->resolve($city);
        }
        catch (\Exception $e) {
            return new JsonResponse(['exception' => $e->getMessage()], $e->getCode()??500);
        }
        $weather=$this->weatherDataFetcher->fetchWeatherData($city);
        return new JsonResponse($weather);
    }
}
