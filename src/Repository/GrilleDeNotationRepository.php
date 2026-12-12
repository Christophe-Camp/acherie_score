<?php

namespace App\Repository;

use App\Entity\GrilleDeNotation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GrilleDeNotation>
 */
class GrilleDeNotationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GrilleDeNotation::class);
    }

    // Récupérer toutes les grilles d'une partie
    public function findByPartie(int $partieId): array
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.partie = :partieId')
            ->setParameter('partieId', $partieId)
            ->orderBy('g.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
//    /**
//     * @return GrilleDeNotation[] Returns an array of GrilleDeNotation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('g.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?GrilleDeNotation
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
