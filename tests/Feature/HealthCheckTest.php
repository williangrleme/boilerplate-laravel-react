<?php

declare(strict_types=1);

use function Pest\Laravel\artisan;
use function Pest\Laravel\getJson;

it('expoe /health com todos os checks ok', function (): void {
    artisan('health:check')->assertSuccessful();

    $results = getJson('/health')
        ->assertOk()
        ->json('checkResults');

    expect($results)->not->toBeEmpty();

    foreach ($results as $result) {
        expect($result['status'])->toBe('ok');
    }
});
