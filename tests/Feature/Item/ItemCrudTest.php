<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Item;
use App\Support\OwnerContext;

it('cria um item pela stack', function (): void {
    setupUserWithPermissions(['items create']);

    $this->assertSuccessRedirect($this->post('/items', ['name' => 'Novo Item']), '/items');
    $this->assertModelWasCreated('items', ['name' => 'Novo Item']);
});

it('cria item inativo com categoria quando is_active vem como "0"', function (): void {
    $user = setupUserWithPermissions(['items create']);
    $category = OwnerContext::actingAs($user, fn () => Category::factory()->create());

    $this->assertSuccessRedirect(
        $this->post('/items', [
            'name' => 'Inativo',
            'category_id' => $category->id,
            'is_active' => '0',
        ]),
        '/items',
    );

    $this->assertModelWasCreated('items', [
        'name' => 'Inativo',
        'category_id' => $category->id,
        'is_active' => false,
    ]);
});

it('atualiza um item', function (): void {
    $user = setupUserWithPermissions(['items edit']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create());

    $this->assertSuccessRedirect($this->put("/items/{$item->id}", ['name' => 'Editado']), '/items');
    $this->assertModelWasUpdated('items', ['id' => $item->id, 'name' => 'Editado']);
});

it('exclui um item (soft delete)', function (): void {
    $user = setupUserWithPermissions(['items destroy']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create());

    $this->assertSuccessRedirect($this->delete("/items/{$item->id}"), '/items');
    $this->assertModelWasDeleted('items', ['id' => $item->id]);
});
