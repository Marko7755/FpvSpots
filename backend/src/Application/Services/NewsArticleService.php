<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Dto\NewsArticleDTO;
use App\Application\Interfaces\Repositories\NewsArticleRepositoryInterface;
use App\Entity\NewsArticle;
use DateTimeInterface;

final class NewsArticleService
{
    public function __construct(private readonly NewsArticleRepositoryInterface $newsArticleRepository)
    {
    }

    /** @return list<NewsArticleDTO> */
    public function getPublished(?int $categoryId): array
    {
        return array_map($this->toDto(...), $this->newsArticleRepository->findPublished($categoryId));
    }

    public function getPublishedById(int $id): ?NewsArticleDTO
    {
        $article = $this->newsArticleRepository->findPublishedById($id);

        if ($article === null) {
            return null;
        }

        return $this->toDto($article, $article->getContent());
    }

    private function toDto(NewsArticle $article, ?string $content = null): NewsArticleDTO
    {
        $author = $article->getAuthor();
        $category = $article->getCategory();
        $publishedAt = $article->getPublishedAt()
            ?? throw new \LogicException('A published article must have a publication date.');

        return new NewsArticleDTO(
            id: $article->getId() ?? throw new \LogicException('A stored article must have an ID.'),
            title: $article->getTitle(),
            summary: $article->getSummary(),
            categoryId: $category->getId() ?? throw new \LogicException('A stored category must have an ID.'),
            categoryName: $category->getName(),
            authorId: $author->getId() ?? throw new \LogicException('A stored author must have an ID.'),
            authorDisplayName: $author->getDisplayName(),
            publishedAt: $publishedAt->format(DateTimeInterface::ATOM),
            imagePath: $article->getImagePath(),
            content: $content,
        );
    }
}
