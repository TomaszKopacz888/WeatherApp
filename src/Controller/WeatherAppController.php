<?php

namespace App\Controller;

use App\Entity\CityData;
use App\Service\City\CityResolver;
use App\Service\Weather\WeatherDataFetcher;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherAppController extends AbstractController
{
    private CityResolver $cityResolver;
    private WeatherDataFetcher $weatherDataFetcher;

    public function __construct(CityResolver $cityResolver, WeatherDataFetcher $weatherDataFetcher)
    {
        $this->cityResolver = $cityResolver;
        $this->weatherDataFetcher = $weatherDataFetcher;
    }

    #[Route('/', name: 'app_weather_app')]
    public function index(): Response
    {

        /** @var CityData[] $cities */
        $cities = $this->cityResolver->resolveAll();
        $citiesData = [];
        foreach ($cities as $city) {
            $citiesData[] = ['city' => $city->getName(), 'weather' => $this->weatherDataFetcher->fetchWeatherData($city)->toDTO()];
        }
        return $this->render('weather_app/index.html.twig', ['citiesData' => $citiesData]);
    }
}
