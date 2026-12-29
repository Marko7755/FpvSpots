<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum UserRole: string
{
    case User = 'ROLE_USER';
    case Editor = 'ROLE_EDITOR';
    case Admin = 'ROLE_ADMIN';
}
