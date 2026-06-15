<?php

declare(strict_types=1);

use App\Exceptions\ValidateDeleteException;
use App\Models\Category;
use App\Models\Item;
use App\Repositories\CategoryRepository;
use App\Support\OwnerContext;

it('bloqueia excluir uma category com itens vinculados', function (): void {
    $this->expectException(ValidateDeleteException::class);

    $user = setupUserWithPermissions([]);

    OwnerContext::actingAs($user, function (): void {
        $category = Category::factory()->create();
        Item::factory()->create(['category_id' => $category->id]);

        app(CategoryRepository::class)->delete($category);
    });
});

it('permite excluir uma category sem itens', function (): void {
    $user = setupUserWithPermissions([]);

    $category = OwnerContext::actingAs($user, function () {
        $category = Category::factory()->create();
        app(CategoryRepository::class)->delete($category);

        return $category;
    });

    $this->assertModelWasDeleted('categories', ['id' => $category->id]);
});
