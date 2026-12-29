<?php

declare(strict_types=1);

namespace App\Application\Dto;

use JsonSerializable;

final readonly class NewsArticleDTO implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $title,
        public string $summary,
        public int $categoryId,
        public string $categoryName,
        public int $authorId,
        public string $authorDisplayName,
        public string $publishedAt,
        public ?string $imagePath,
        public ?string $content = null,
    ) {
    }

    public function jsonSerialize(): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'category' => ['id' => $this->categoryId, 'name' => $this->categoryName],
            'author' => ['id' => $this->authorId, 'displayName' => $this->authorDisplayName],
            'publishedAt' => $this->publishedAt,
            'imagePath' => $this->imagePath,
        ];

        if ($this->content !== null) {
            $data['content'] = $this->content;
        }

        return $data;
    }
}
