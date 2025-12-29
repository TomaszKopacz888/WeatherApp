<?php

namespace App\Repository;

use App\Entity\WeatherData;
use App\Interface\Weather\WeatherRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WeatherData>
 */
class WeatherDataRepository extends ServiceEntityRepository implements WeatherRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WeatherData::class);
    }

    public function findLastByCity(string $city): ?WeatherData
    {
        return $this->createQueryBuilder('w')
            ->join('w.city', 'c')
            ->where('c.name = :city')
            ->setParameter('city', $city)
            ->orderBy('w.measurementTime', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function save(WeatherData $weatherData): void
    {
        $em = $this->getEntityManager();
        $em->persist($weatherData);
        $em->flush();
    }
}
