<?php

declare(strict_types=1);

use App\Models\User;

it('emite token com credenciais validas', function (): void {
    $user = User::factory()->create(['password' => 'secret123']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'secret123',
    ]);

    $this->assertApiSuccess($response);
    $response->assertJsonPath('data.token_type', 'bearer');
    $this->assertIsString($response->json('data.token'));
});

it('rejeita credenciais invalidas com 401', function (): void {
    $user = User::factory()->create(['password' => 'secret123']);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'errado',
    ]);

    $this->assertApiError($response, 401);
});

it('bloqueia /me sem token com 401', function (): void {
    $this->assertApiError($this->getJson('/api/v1/auth/me'), 401);
});

it('retorna o usuario autenticado em /me', function (): void {
    $user = User::factory()->create();

    $response = $this->withToken($this->tokenFor($user))->getJson('/api/v1/auth/me');

    $this->assertApiSuccess($response);
    $response->assertJsonPath('data.email', $user->email);
});
