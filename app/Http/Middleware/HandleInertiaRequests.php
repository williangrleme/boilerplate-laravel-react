<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'permissions' => $this->permissions($request->user()),
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }

    /**
     * Permissions grouped by resource: { resource: [action, ...] }.
     *
     * @return array<string, list<string>>
     */
    private function permissions(?Authenticatable $user): array
    {
        if (! $user instanceof User) {
            return [];
        }

        $grouped = [];

        foreach ($user->getAllPermissions() as $permission) {
            $parts = explode(' ', (string) $permission->name, 2);

            if (count($parts) !== 2) {
                continue;
            }

            [$resource, $action] = $parts;
            $grouped[$resource][] = $action;
        }

        return $grouped;
    }
}
