<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;

class OwnerContext
{
    private static ?User $override = null;

    public static function current(): ?User
    {
        if (self::$override !== null) {
            return self::$override;
        }

        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    public static function id(): ?int
    {
        $owner = self::current();

        return $owner === null ? null : (int) $owner->getKey();
    }

    public static function actingAs(User $user, Closure $callback): mixed
    {
        $previous = self::$override;
        self::$override = $user;

        try {
            return $callback();
        } finally {
            self::$override = $previous;
        }
    }
}
