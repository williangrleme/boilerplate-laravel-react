<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\PermissionMapper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();

        if ($route instanceof Route) {
            $name = $route->getName();

            if ($name !== null && $name !== '') {
                $permission = PermissionMapper::permission($name, $route->getActionMethod());
                abort_unless($request->user()?->can($permission) ?? false, 403);
            }
        }

        return $next($request);
    }
}
