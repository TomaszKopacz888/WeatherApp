<?php

namespace App\Entity;

use App\DTO\CityDataDTO;
use App\Repository\CityDataRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CityDataRepository::class)]
class CityData
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?float $latitude = null;

    #[ORM\Column]
    private ?float $longitude = null;

    #[ORM\Column(length: 2)]
    private ?string $country = null;

    /**
     * @param string|null $name
     * @param float|null $latitude
     * @param float|null $longitude
     * @param string|null $country
     */
    public function __construct(?string $name, ?float $latitude, ?float $longitude, ?string $country)
    {
        $this->name = $name;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->country = $country;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function toDTO(): CityDataDTO
    {
        return new CityDataDTO(
            $this->name,
            $this->country,
            $this->latitude,
            $this->longitude,
        );
    }

    public static function fromDTO(CityDataDTO $dto): self
    {
        //TODO:: walidacja danych!!!
        return new self(
            $dto->name,
            $dto->lat,
            $dto->lon,
            $dto->country
        );
    }
}
