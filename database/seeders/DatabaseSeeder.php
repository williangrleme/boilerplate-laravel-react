<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use App\Support\OwnerContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.test',
        ]);
        $superAdmin->assignRole('Super Admin');

        $editor = User::factory()->create([
            'name' => 'Editor',
            'email' => 'editor@example.test',
        ]);
        $editor->assignRole('Editor');

        OwnerContext::actingAs($editor, fn () => Item::factory()->count(3)->create());
        OwnerContext::actingAs($superAdmin, fn () => Item::factory()->count(2)->create());
    }
}
