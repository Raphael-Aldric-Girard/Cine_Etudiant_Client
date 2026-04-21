<?php

namespace App\Repository;

use App\Entity\ChoixFilm;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ChoixFilm>
 */
class ChoixFilmRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ChoixFilm::class);
    }

    //    /**
    //     * @return ChoixFilm[] Returns an array of ChoixFilm objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ChoixFilm
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    // va chercher tous les choix de film d'un sondage
    public function vaChercherChoixFilmDUnSondage($id_sondage){
        return $this->createQueryBuilder('c')
            ->andWhere('c.sondage = :id_sondage')
            ->setParameter('id_sondage', $id_sondage)
            ->getQuery()
            ->getResult()
        ; 
    }
}
