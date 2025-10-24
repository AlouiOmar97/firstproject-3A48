<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    //    /**
    //     * @return Book[] Returns an array of Book objects
    //     */
        public function findBooksByAuthor($username)
        {
            return $this->createQueryBuilder('b')
                 ->join('b.author', 'a')
                 ->addSelect('a')
                ->andWhere('a.username LIKE :username')
                ->setParameter('username', '%'.$username.'%')
              //  ->andWhere('b.exampleField = :val')
              //  ->setParameter('val', $value)
              //  ->orderBy('b.id', 'ASC')
              //  ->setMaxResults(10)
                ->getQuery()
                ->getResult()
            ;
        }


        public function findBooksByAuthorDQL($username)
        {
            return $this->getEntityManager()
                ->createQuery("SELECT b, a FROM App\Entity\Book b JOIN b.author a WHERE a.username LIKE :username")
                ->setParameter('username', '%'.$username.'%')
                ->getResult()
            ;
        }

    //    public function findOneBySomeField($value): ?Book
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
