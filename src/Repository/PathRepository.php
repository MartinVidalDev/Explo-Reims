<?php

namespace App\Repository;

use App\Entity\Itinerary;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use PhpParser\Node\Expr\Array_;

/**
 * @extends ServiceEntityRepository<Itinerary>
 */
class PathRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Itinerary::class);
    }

    public function SearchPlaceForOneItinerary(Int $id, String $text):?Itinerary
    {
        $req =$this->createQueryBuilder('i')
            ->Select('i,po as pathOrder,p as place,c as category')
            ->leftJoin('i.pathOrder', 'po')
            ->leftJoin('po.place', 'p')
            ->leftJoin('p.category', 'c')
            ->andWhere('i.id = :id')
            ->setParameter('id', $id);
        if (!empty($text)) {
            $req->andWhere('(p.name LIKE :val)')
                ->setParameter('val', '%' . $text . '%');
        }
        return $req->getQuery()->getOneOrNullResult();
    }

    //    /**
    //     * @return Itinerary[] Returns an array of Itinerary objects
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

    //    public function findOneBySomeField($value): ?Itinerary
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
