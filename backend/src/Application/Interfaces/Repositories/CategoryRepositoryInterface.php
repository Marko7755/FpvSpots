<?php

declare(strict_types=1);

namespace App\Application\Interfaces\Repositories;

use App\Entity\Category;

interface CategoryRepositoryInterface
{
    /** @return list<Category> */
    public function findAllOrderedByName(): array;
}
