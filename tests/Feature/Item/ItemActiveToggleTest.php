<?php

declare(strict_types=1);

use App\Models\Item;
use App\Support\OwnerContext;

it('bloqueia o toggle sem a permissao items active', function (): void {
    $user = setupUserWithPermissions(['items edit']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create(['is_active' => true]));

    $this->patch("/items/{$item->id}/active")->assertForbidden();
});

it('alterna is_active com a permissao items active', function (): void {
    $user = setupUserWithPermissions(['items active']);
    $item = OwnerContext::actingAs($user, fn () => Item::factory()->create(['is_active' => true]));

    $this->assertSuccessRedirect($this->patch("/items/{$item->id}/active"), '/items');
    $this->assertFalse($item->fresh()->is_active);
});
