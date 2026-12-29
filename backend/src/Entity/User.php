<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\UserRole;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 254, unique: true)]
    private string $email;

    #[ORM\Column(length: 120)]
    private string $displayName;

    #[ORM\Column(length: 255)]
    private string $passwordHash;

    #[ORM\Column(length: 20, enumType: UserRole::class)]
    private UserRole $role = UserRole::User;

    #[ORM\Column]
    private bool $active = true;

    public function __construct(string $email, string $displayName, string $passwordHash)
    {
        $email = trim($email);
        $displayName = trim($displayName);

        if ($email === '' || $displayName === '' || $passwordHash === '') {
            throw new \InvalidArgumentException('Email, display name and password hash are required.');
        }

        $this->email = $email;
        $this->displayName = $displayName;
        $this->passwordHash = $passwordHash;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function isActive(): bool
    {
        return $this->active;
    }
}
