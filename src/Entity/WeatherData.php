<?php

namespace App\Entity;

use App\DTO\WeatherDataDTO;
use App\Repository\WeatherDataRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WeatherDataRepository::class)]
class WeatherData
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $weatherName = null;

    #[ORM\Column(length: 255)]
    private ?string $weatherDescription = null;

    #[ORM\Column(length: 5)]
    private ?string $icon = null;

    #[ORM\Column]
    private ?float $temperature = null;

    #[ORM\Column]
    private ?float $temperatureFeelsLike = null;

    #[ORM\Column]
    private ?float $windSpeed = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $sunrise = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $sunset = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $measurementTime = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?CityData $city = null;

    /**
     * @param string|null $weatherName
     * @param string|null $weatherDescription
     * @param string|null $icon
     * @param float|null $temperature
     * @param float|null $temperatureFeelsLike
     * @param float|null $windSpeed
     * @param \DateTimeImmutable|null $sunrise
     * @param \DateTimeImmutable|null $sunset
     * @param \DateTimeImmutable|null $measurementTime
     * @param CityData|null $city
     */
    public function __construct(?string $weatherName, ?string $weatherDescription, ?string $icon, ?float $temperature, ?float $temperatureFeelsLike, ?float $windSpeed, ?\DateTimeImmutable $sunrise, ?\DateTimeImmutable $sunset, ?\DateTimeImmutable $measurementTime, ?CityData $city)
    {
        $this->weatherName = $weatherName;
        $this->weatherDescription = $weatherDescription;
        $this->icon = $icon;
        $this->temperature = $temperature;
        $this->temperatureFeelsLike = $temperatureFeelsLike;
        $this->windSpeed = $windSpeed;
        $this->sunrise = $sunrise;
        $this->sunset = $sunset;
        $this->measurementTime = $measurementTime;
        $this->city = $city;
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWeatherName(): ?string
    {
        return $this->weatherName;
    }

    public function setWeatherName(string $weatherName): static
    {
        $this->weatherName = $weatherName;

        return $this;
    }

    public function getWeatherDescription(): ?string
    {
        return $this->weatherDescription;
    }

    public function setWeatherDescription(string $weatherDescription): static
    {
        $this->weatherDescription = $weatherDescription;

        return $this;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function setIcon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(float $temperature): static
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function getTemperatureFeelsLike(): ?float
    {
        return $this->temperatureFeelsLike;
    }

    public function setTemperatureFeelsLike(float $temperatureFeelsLike): static
    {
        $this->temperatureFeelsLike = $temperatureFeelsLike;

        return $this;
    }

    public function getWindSpeed(): ?float
    {
        return $this->windSpeed;
    }

    public function setWindSpeed(float $windSpeed): static
    {
        $this->windSpeed = $windSpeed;

        return $this;
    }

    public function getSunrise(): ?\DateTimeImmutable
    {
        return $this->sunrise;
    }

    public function setSunrise(\DateTimeImmutable $sunrise): static
    {
        $this->sunrise = $sunrise;

        return $this;
    }

    public function getSunset(): ?\DateTimeImmutable
    {
        return $this->sunset;
    }

    public function setSunset(\DateTimeImmutable $sunset): static
    {
        $this->sunset = $sunset;

        return $this;
    }

    public function getMeasurementTime(): ?\DateTimeImmutable
    {
        return $this->measurementTime;
    }

    public function setMeasurementTime(\DateTimeImmutable $measurementTime): static
    {
        $this->measurementTime = $measurementTime;

        return $this;
    }

    public function getCity(): ?CityData
    {
        return $this->city;
    }

    public function setCity(?CityData $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function toDTO(): WeatherDataDTO
    {
        return new WeatherDataDTO(
            $this->weatherName,
            $this->weatherDescription,
            $this->icon,
            $this->temperature,
            $this->temperatureFeelsLike,
            $this->windSpeed,
            $this->sunrise,
            $this->sunset,
            $this->measurementTime
        );
    }

    public static function fromDTO(WeatherDataDTO $dto, CityData $city): self
    {
        //TODO::walidacja danych
        return new self(
            $dto->weatherName,
            $dto->weatherDescription,
            $dto->icon,
            $dto->temperature,
            $dto->feelsLike,
            $dto->windSpeed,
            $dto->sunrise,
            $dto->sunset,
            $dto->measurementTime,
            $city
        );
    }
}
