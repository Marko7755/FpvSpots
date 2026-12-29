<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Application\Interfaces\Repositories\CategoryRepositoryInterface;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;

final class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    /** @return list<Category> */
    public function findAllOrderedByName(): array
    {
        return $this->entityManager
            ->getRepository(Category::class)
            ->findBy([], ['name' => 'ASC']);
    }
}
