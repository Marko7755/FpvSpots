<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Interfaces\Repositories\CategoryRepositoryInterface;
use App\Entity\Category;

final class CategoryService
{
    public function __construct(private readonly CategoryRepositoryInterface $categoryRepository)
    {
    }

    /** @return list<array{id: int, name: string}> */
    public function getAll(): array
    {
        /*
        return array_map(
            static fn (Category $category): array => [
                'id' => $category->getId(),
                'name' => $category->getName(),
            ],
            $this->categories->findAllOrderedByName(),
        );
        */

        $toRecord = static fn (Category $category): array => [
            'id' => $category->getId(),
            'name' => $category->getName(),
        ];

        $categories = $this->categoryRepository->findAllOrderedByName();

        return array_map($toRecord, $categories);

    }
}
