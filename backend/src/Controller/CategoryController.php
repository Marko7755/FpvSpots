<?php

declare(strict_types=1);

namespace App\Controller;

use App\Application\Services\CategoryService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController
{
    public function __construct(private readonly CategoryService $categoryService)
    {
    }

    #[Route('/api/v1/categories', name: 'api_v1_categories', methods: ['GET'])]
    public function getAll(): JsonResponse
    {
        return new JsonResponse(['data' => $this->categoryService->getAll()]);
    }
}
