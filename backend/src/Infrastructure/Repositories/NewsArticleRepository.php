<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Application\Interfaces\Repositories\NewsArticleRepositoryInterface;
use App\Entity\Enum\NewsStatus;
use App\Entity\NewsArticle;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

final class NewsArticleRepository implements NewsArticleRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    /** @return list<NewsArticle> */
    public function findPublished(?int $categoryId): array
    {
        $queryBuilder = $this->createPublishedQuery()
            ->orderBy('article.publishedAt', 'DESC')
            ->addOrderBy('article.id', 'DESC');

        if ($categoryId !== null) {
            $queryBuilder
                ->andWhere('category.id = :categoryId')
                ->setParameter('categoryId', $categoryId);
        }

        return $queryBuilder->getQuery()->getResult();
    }

    public function findPublishedById(int $id): ?NewsArticle
    {
        return $this->createPublishedQuery()
            ->andWhere('article.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    private function createPublishedQuery(): QueryBuilder
    {
        return $this->entityManager->createQueryBuilder()
            ->select('article', 'category', 'author') //include in EF
            ->from(NewsArticle::class, 'article')
            ->innerJoin('article.category', 'category')
            ->innerJoin('article.author', 'author')
            ->where('article.status = :status')
            ->andWhere('article.publishedAt IS NOT NULL')
            ->setParameter('status', NewsStatus::Published->value);
    }
}
