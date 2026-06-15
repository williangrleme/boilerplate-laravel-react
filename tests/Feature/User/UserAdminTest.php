<?php

declare(strict_types=1);

use App\Models\User;
use Spatie\Permission\Models\Role;

it('lista usuarios com a permissao users index', function (): void {
    setupUserWithPermissions(['users index']);
    User::factory()->count(2)->create();

    $this->get('/users')->assertOk();
});

it('cria usuario com role e cpf encriptado', function (): void {
    setupUserWithPermissions(['users create']);
    Role::findOrCreate('Editor', 'web');

    $response = $this->post('/users', [
        'name' => 'Novo',
        'email' => 'novo@example.test',
        'cpf' => '11122233344',
        'password' => 'secret123',
        'roles' => ['Editor'],
    ]);

    $this->assertSuccessRedirect($response, '/users');
    $this->assertModelWasCreated('users', ['email' => 'novo@example.test']);

    $novo = User::whereBlind('cpf', 'cpf_index', '11122233344')->first();
    $this->assertNotNull($novo);
    $this->assertTrue($novo->hasRole('Editor'));
});

it('bloqueia criar usuario sem permissao com 403', function (): void {
    setupUserWithPermissions([]);

    $this->post('/users', [
        'name' => 'X',
        'email' => 'x@example.test',
        'password' => 'secret123',
    ])->assertForbidden();
});

it('rejeita cpf duplicado com erro de validacao', function (): void {
    setupUserWithPermissions(['users create']);
    User::factory()->create(['cpf' => '55566677788']);

    $response = $this->post('/users', [
        'name' => 'Dup',
        'email' => 'dup@example.test',
        'cpf' => '55566677788',
        'password' => 'secret123',
    ]);

    $response->assertSessionHasErrors('cpf');
});
