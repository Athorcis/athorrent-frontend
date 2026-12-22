<?php

declare(strict_types=1);

namespace Athorrent\Database\Type;

enum UserRole: string
{
    case User = 'ROLE_USER';
    case Admin = 'ROLE_ADMIN';

    public static function fromOrSelf(string|self $value): self
    {
        if ($value instanceof self) {
            return $value;
        }

        return self::from($value);
    }
}
