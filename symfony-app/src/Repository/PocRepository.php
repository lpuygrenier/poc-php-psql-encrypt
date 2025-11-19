<?php

namespace App\Repository;

use App\Entity\Poc;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Poc>
 */
class PocRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Poc::class);
    }

    //    /**
    //     * @return Poc[] Returns an array of Poc objects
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

    //    public function findOneBySomeField($value): ?Poc
    //    {
    //        return $this->createQueryBuilder('p')
    //        ->andWhere('p.someField = :val')
    //        ->setParameter('val', $value)
    //        ->getQuery()
    //        ->getOneOrNullResult()
    //    ;
    //    }
}