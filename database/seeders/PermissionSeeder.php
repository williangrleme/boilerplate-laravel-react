<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BaseModel;
use App\Support\PermissionMapper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->derivePermissions() as $name) {
            Permission::findOrCreate($name, 'web');
        }
    }

    /**
     * @return list<string>
     */
    private function derivePermissions(): array
    {
        $permissions = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            if (! in_array('check-permission', $route->gatherMiddleware(), true)) {
                continue;
            }

            $name = $route->getName();

            if ($name === null || $name === '') {
                continue;
            }

            $resource = PermissionMapper::resource($name);
            $permissions[] = PermissionMapper::permission($name, $route->getActionMethod());

            foreach ($this->resourceExtras($resource) as $extra) {
                $permissions[] = $extra;
            }
        }

        return array_values(array_unique($permissions));
    }

    /**
     * Owned resources also get view-any/manage-any; is_active resources get active.
     *
     * @return list<string>
     */
    private function resourceExtras(string $resource): array
    {
        $modelClass = 'App\\Models\\'.Str::studly(Str::singular($resource));

        if (! class_exists($modelClass) || ! is_subclass_of($modelClass, BaseModel::class)) {
            return [];
        }

        /** @var BaseModel $model */
        $model = new $modelClass;
        $extras = [];

        if ($model->isUserOwned()) {
            $extras[] = "{$resource} view-any";
            $extras[] = "{$resource} manage-any";
        }

        if (in_array('is_active', $model->getFillable(), true)) {
            $extras[] = "{$resource} active";
        }

        return $extras;
    }
}
