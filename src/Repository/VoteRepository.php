<?php

namespace App\Repository;

use App\Entity\Vote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vote>
 */
class VoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vote::class);
    }

    //    /**
    //     * @return Vote[] Returns an array of Vote objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('v.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Vote
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

        // methode pour vérifier si un user a déjà voté pour un sondage
     public function aDejaVote($id_sondage, $id_user): ?Vote
    {
        return $this->createQueryBuilder('v')
            ->join('v.id_choixfilm', 'c')
            ->andWhere('c.sondage = :id_sondage')
            ->andWhere('v.id_MovieLover = :id_user')
            ->setParameter('id_sondage', $id_sondage)
            ->setParameter('id_user', $id_user)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}
