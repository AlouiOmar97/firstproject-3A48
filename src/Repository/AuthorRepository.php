<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Author>
 */
class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }

    //    /**
    //     * @return Author[] Returns an array of Author objects
    //     */
        public function findAuthorByUsername($username)
        {
            return $this->createQueryBuilder('a')
                ->andWhere('a.username LIKE :username')
                ->setParameter('username', '%'.$username.'%')
                ->orderBy('a.id', 'ASC')
                ->setMaxResults(2)
                ->getQuery()
                ->getResult()
            ;
        }


        public function findAuthorByNbBooks($nbBooks)
        {
            return $this->createQueryBuilder('a')
                ->select('Count(a.id)')            
                ->andWhere('a.nbBooks < :nbBooks')
                ->setParameter('nbBooks', $nbBooks)
                //->orderBy('a.id', 'ASC')
                //->setMaxResults(2)
                ->getQuery()
                ->getSingleResult()
            ;
        }

        public function findAuthorGroupByNbBooks($nbBooks)
        {
            return $this->createQueryBuilder('a')
                ->select('Count(a.id) as nbAuthors, a.nbBooks')            
                ->groupBy('a.nbBooks')
                //->orderBy('a.id', 'ASC')
                //->setMaxResults(2)
                ->getQuery()
                ->getScalarResult()
            ;
        }

    //    public function findOneBySomeField($value): ?Author
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
