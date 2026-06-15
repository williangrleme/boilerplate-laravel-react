<?php

declare(strict_types=1);

use App\Models\Item;
use App\Models\User;
use App\Support\OwnerContext;

it('lista apenas os itens do dono sem view-any', function (): void {
    $owner = setupUserWithPermissions(['items index']);
    $other = User::factory()->create();

    OwnerContext::actingAs($owner, fn () => Item::factory()->count(2)->create());
    OwnerContext::actingAs($other, fn () => Item::factory()->count(3)->create());

    $this->assertCount(2, Item::all());
});

it('lista todos os itens com view-any', function (): void {
    $admin = setupUserWithPermissions(['items index', 'items view-any']);
    $other = User::factory()->create();

    OwnerContext::actingAs($admin, fn () => Item::factory()->count(2)->create());
    OwnerContext::actingAs($other, fn () => Item::factory()->count(3)->create());

    $this->assertCount(5, Item::all());
});

it('atribui o owner automaticamente ao criar', function (): void {
    $user = setupUserWithPermissions(['items create']);

    $item = Item::create(['name' => 'Teste']);

    $this->assertSame($user->id, $item->owner_id);
});
