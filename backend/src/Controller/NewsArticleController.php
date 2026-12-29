<?php

declare(strict_types=1);

namespace App\Controller;

use App\Application\Services\NewsArticleService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsArticleController
{
    private const MAX_ID = 2147483647;

    public function __construct(private readonly NewsArticleService $newsArticleService)
    {
    }

    #[Route('/api/v1/news', name: 'api_v1_news', methods: ['GET'])]
    public function getAll(Request $request): JsonResponse
    {
        $categoryId = null;
        $query = $request->query->all();

        if (array_key_exists('categoryId', $query)) {
            $categoryId = $this->parsePositiveId($query['categoryId']);

            if ($categoryId === null) {
                return new JsonResponse(
                    ['error' => 'ID kategorije mora biti pozitivan cijeli broj u dopuštenom rasponu.'],
                    Response::HTTP_BAD_REQUEST,
                );
            }
        }

        return new JsonResponse(['data' => $this->newsArticleService->getPublished($categoryId)]);
    }

    #[Route('/api/v1/news/{id}', name: 'api_v1_news_show', methods: ['GET'])]
    public function getById(string $id): JsonResponse
    {
        $articleId = $this->parsePositiveId($id);
        $article = $articleId === null ? null : $this->newsArticleService->getPublishedById($articleId);

        if ($article === null) {
            return new JsonResponse(['error' => 'Vijest nije pronađena.'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $article]);
    }

    private function parsePositiveId(mixed $value): ?int
    {
        if (!is_string($value) || preg_match('/^[1-9][0-9]*$/D', $value) !== 1) {
            return null;
        }

        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['max_range' => self::MAX_ID]]);

        return $id === false ? null : $id;
    }
}
