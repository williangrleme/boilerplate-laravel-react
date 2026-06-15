<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

class PermissionMapper
{
    /**
     * Controller actions that map to a different permission verb.
     *
     * @var array<string, string>
     */
    private const ACTION_MAP = [
        'store' => 'create',
        'update' => 'edit',
        'move' => 'edit',
    ];

    public static function normalizeAction(string $action): string
    {
        return self::ACTION_MAP[$action] ?? $action;
    }

    public static function resource(string $routeName): string
    {
        return Str::before($routeName, '.');
    }

    public static function permission(string $routeName, string $action): string
    {
        return self::resource($routeName).' '.self::normalizeAction($action);
    }
}
