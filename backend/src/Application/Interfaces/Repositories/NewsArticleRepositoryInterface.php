<?php

declare(strict_types=1);

namespace App\Application\Interfaces\Repositories;

use App\Entity\NewsArticle;

interface NewsArticleRepositoryInterface
{
    /** @return list<NewsArticle> */
    public function findPublished(?int $categoryId): array;

    public function findPublishedById(int $id): ?NewsArticle;
}
