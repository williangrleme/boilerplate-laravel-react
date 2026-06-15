<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Item;
use App\Services\OrderService;
use App\Support\OwnerContext;

/**
 * @return array{0: Item, 1: Item, 2: Item}
 */
function threeItems(): array
{
    $category = Category::factory()->create();

    return [
        Item::factory()->create(['category_id' => $category->id]),
        Item::factory()->create(['category_id' => $category->id]),
        Item::factory()->create(['category_id' => $category->id]),
    ];
}

it('numera em sequencia dentro do grupo', function (): void {
    $user = setupUserWithPermissions([]);

    $orders = OwnerContext::actingAs($user, fn () => collect(threeItems())->pluck('order')->all());

    $this->assertSame([1, 2, 3], $orders);
});

it('reordena ao mover para outra posicao', function (): void {
    $user = setupUserWithPermissions([]);

    [$a, $b, $c] = OwnerContext::actingAs($user, fn () => threeItems());

    OwnerContext::actingAs($user, fn () => app(OrderService::class)->moveToPosition($c, 1));

    $this->assertSame(1, $c->fresh()->order);
    $this->assertSame(2, $a->fresh()->order);
    $this->assertSame(3, $b->fresh()->order);
});

it('fecha o buraco ao soft-deletar', function (): void {
    $user = setupUserWithPermissions([]);

    [$a, $b, $c] = OwnerContext::actingAs($user, fn () => threeItems());

    OwnerContext::actingAs($user, fn () => $b->delete());

    $this->assertSame(1, $a->fresh()->order);
    $this->assertSame(2, $c->fresh()->order);
});

it('manda para o fim ao restaurar', function (): void {
    $user = setupUserWithPermissions([]);

    [$a, $b] = OwnerContext::actingAs($user, function () {
        $category = Category::factory()->create();

        return [
            Item::factory()->create(['category_id' => $category->id]),
            Item::factory()->create(['category_id' => $category->id]),
        ];
    });

    OwnerContext::actingAs($user, function () use ($a): void {
        $a->delete();
        $a->restore();
    });

    $this->assertSame(1, $b->fresh()->order);
    $this->assertSame(2, $a->fresh()->order);
});
