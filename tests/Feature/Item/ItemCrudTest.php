<?php

declare(strict_types=1);

use App\Models\Item;
use App\Support\OwnerContext;

it('cria um item pela stack', function (): void {
    setupUserWithPermissions(['items create']);

    $this->assertSuccessRedirect($this->post('/items', ['name' => 'Novo Item']), '/items');
    $this->assertModelWasCreated('items', ['name' => 'Novo Item']);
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
