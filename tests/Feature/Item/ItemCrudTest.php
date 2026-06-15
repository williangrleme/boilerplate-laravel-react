<?php

declare(strict_types=1);

use App\Models\Item;
use App\Support\OwnerContext;

it('cria um item pela stack', function (): void {
    setupUserWithPermissions(['items create']);

    $this->post('/items', ['name' => 'Novo Item'])->assertRedirect('/items');

    $this->assertDatabaseHas('items', ['name' => 'Novo Item']);
});

it('atualiza um item', function (): void {
    $user = setupUserWithPermissions(['items edit']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create());

    $this->put("/items/{$item->id}", ['name' => 'Editado'])->assertRedirect('/items');

    $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Editado']);
});

it('exclui um item (soft delete)', function (): void {
    $user = setupUserWithPermissions(['items destroy']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create());

    $this->delete("/items/{$item->id}")->assertRedirect('/items');

    $this->assertSoftDeleted('items', ['id' => $item->id]);
});
