<?php

declare(strict_types=1);

use App\Models\Item;
use App\Support\OwnerContext;

it('lista itens com token e permissao', function (): void {
    $user = setupUserWithPermissions(['items index']);
    OwnerContext::actingAs($user, fn () => Item::factory()->count(2)->create());

    $response = $this->withToken($this->tokenFor($user))->getJson('/api/v1/items');

    $this->assertApiSuccess($response);
    $response->assertJsonCount(2, 'data');
});

it('cria item via API', function (): void {
    $user = setupUserWithPermissions(['items create']);

    $response = $this->withToken($this->tokenFor($user))
        ->postJson('/api/v1/items', ['name' => 'Via API']);

    $this->assertApiSuccess($response);
    $this->assertModelWasCreated('items', ['name' => 'Via API']);
});

it('bloqueia sem token com 401', function (): void {
    $this->assertApiError($this->getJson('/api/v1/items'), 401);
});

it('bloqueia sem permissao com 403', function (): void {
    $user = setupUserWithPermissions([]);

    $response = $this->withToken($this->tokenFor($user))->getJson('/api/v1/items');

    $this->assertApiError($response, 403);
});

it('valida payload com 422', function (): void {
    $user = setupUserWithPermissions(['items create']);

    $response = $this->withToken($this->tokenFor($user))->postJson('/api/v1/items', []);

    $this->assertApiError($response, 422);
});

it('isola item de outro dono com 404', function (): void {
    $owner = setupUserWithPermissions([], 'OwnerRole');
    $item = OwnerContext::actingAs($owner, fn () => Item::factory()->create());

    $intruder = setupUserWithPermissions(['items show'], 'IntruderRole');
    $response = $this->withToken($this->tokenFor($intruder))
        ->getJson("/api/v1/items/{$item->id}");

    $this->assertApiError($response, 404);
});
