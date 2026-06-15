<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin is the wildcard role: it always holds every permission.
        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $superAdmin->syncPermissions(Permission::all());

        // A limited role: manages only its own items, cannot delete or see others.
        $editor = Role::findOrCreate('Editor', 'web');
        $editor->syncPermissions(
            Permission::query()
                ->whereIn('name', ['items index', 'items create', 'items edit', 'items active'])
                ->get()
        );
    }
}
