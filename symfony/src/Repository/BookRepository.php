<?php

declare(strict_types=1);

namespace App\Repository;


use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use LogicException;
use Symfony\Component\Uid\Ulid;

/**
 * @extends ServiceEntityRepository<Book>
 */
final class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }


    public function get(string|Ulid $bookId): Book
    {
        $book = $this->find($bookId);
        if($book === null){
            throw new LogicException('Book can not be empty');
        }
        return $book;
    }

    public function findAll(): array
    {
        $builder = $this->createQueryBuilder('books');
        $builder->orderBy('books.title');
        return $builder->getQuery()->getResult();
    }
}
