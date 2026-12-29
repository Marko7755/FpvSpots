<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\NewsStatus;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'news_articles')]
class NewsArticle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private string $title;

    #[ORM\Column(length: 500)]
    private string $summary;

    #[ORM\Column(type: Types::TEXT)]
    private string $content;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private User $author;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[ORM\JoinColumn(name: 'category_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private Category $category;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagePath;

    #[ORM\Column(length: 20, enumType: NewsStatus::class)]
    private NewsStatus $status = NewsStatus::Draft;

    #[ORM\Column(nullable: true)]
    private ?DateTimeImmutable $publishedAt = null;

    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    #[ORM\Column]
    private DateTimeImmutable $updatedAt;

    public function __construct(
        string $title,
        string $summary,
        string $content,
        User $author,
        Category $category,
        ?string $imagePath = null,
    ) {
        $title = trim($title);
        $summary = trim($summary);

        if ($title === '' || $summary === '' || trim($content) === '') {
            throw new \InvalidArgumentException('Title, summary and content are required.');
        }

        $this->title = $title;
        $this->summary = $summary;
        $this->content = $content;
        $this->author = $author;
        $this->category = $category;
        $this->imagePath = $imagePath;

        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = $this->createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function getStatus(): NewsStatus
    {
        return $this->status;
    }

    public function getPublishedAt(): ?DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
