<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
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

        OwnerContext::actingAs($editor, function (): void {
            $category = Category::factory()->create();
            Item::factory()->count(3)->create(['category_id' => $category->id]);
        });

        OwnerContext::actingAs($superAdmin, function (): void {
            $category = Category::factory()->create();
            Item::factory()->count(2)->create(['category_id' => $category->id]);
        });
    }
}
