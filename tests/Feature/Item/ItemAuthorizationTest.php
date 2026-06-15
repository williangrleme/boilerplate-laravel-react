<?php

declare(strict_types=1);

use App\Models\Item;
use App\Support\OwnerContext;

it('bloqueia com 403 quem nao tem a permissao', function (): void {
    setupUserWithPermissions([]);

    $this->get('/items')->assertForbidden();
});

it('permite e renderiza o componente quem tem items index', function (): void {
    setupUserWithPermissions(['items index']);

    $this->assertInertiaComponent($this->get('/items'), 'item/index');
});

it('bloqueia destroy sem permissao mesmo podendo listar', function (): void {
    $user = setupUserWithPermissions(['items index']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create());

    $this->delete("/items/{$item->id}")->assertForbidden();
});
