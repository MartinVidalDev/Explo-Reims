<?php

namespace App\Repository;

use App\Entity\Place;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Place>
 */
class PlaceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Place::class);
    }

    /**
     * This query return the id, latitude, longitude and description attributes of PlaceEntity.
     *
     * @return Place[]
     */
    public function findPlaceLocation(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id, p.name, p.latitude, p.longitude, p.description')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Get Return Places that are within the radius.
     *
     * @return Place[] Places that are within the radius
     */
    public function findNearbyPlaces(float $latitude, float $longitude, float $radius = 8): array
    {
        // Using Haversine Formula
        $results = $this->createQueryBuilder('p')
            ->select('p,
            (6371 * acos(
                cos(radians(:latitude))
                * cos(radians(p.latitude))
                * cos(radians(p.longitude) - radians(:longitude))
                + sin(radians(:latitude))
                * sin(radians(p.latitude))
            )) AS distance')
            ->having('distance <= :radius')
            ->setParameter('latitude', $latitude)
            ->setParameter('longitude', $longitude)
            ->setParameter('radius', $radius)
            ->orderBy('distance', 'ASC')
            ->getQuery()
            ->getResult();

        return array_map(fn ($row) => $row[0], $results);
    }

    //    /**
    //     * @return Place[] Returns an array of Place objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Place
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
