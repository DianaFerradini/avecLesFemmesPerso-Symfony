<?php

namespace App\Repository;

use App\Entity\Groupement;
use App\Enum\StatutExercice;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Groupement>
 */
class GroupementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Groupement::class);
    }

    //Renvoie tous les groupements, avec l'exercice en cours de chaque groupement (s'il y en a) et le nombre d'exercices 
    // une ligne du array retourné (exemple) :
    // 0 => [ 0 => Groupement « GIE Bokk Ziguinchor »,    'nbrExercices' => 0 ],
    public function findAllGroupementsWithExerciceEncoursAndNbrExercices(): array {
        return $this->createQueryBuilder('g')
                    ->leftJoin('g.exercices', 'e', 'WITH', 'e.statut = :statut')
                    ->setParameter('statut', StatutExercice::ENCOURS)
                    ->addSelect('e')
                    ->addSelect('(SELECT COUNT(x.id) FROM App\Entity\Exercice x WHERE x.groupement = g) AS nbrExercices')
                    ->orderBy('g.nom', 'ASC')
                    ->getQuery()
                    ->getResult();
    }

//    /**
//     * @return Groupement[] Returns an array of Groupement objects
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

    // public function findOneBySomeField($value): ?Groupement
    // {
    //     return $this->createQueryBuilder('g')
    //         ->andWhere('g.exampleField = :val')
    //         ->setParameter('val', $value)
    //         ->getQuery()
    //         ->getOneOrNullResult()
    //     ;
    // }
}
