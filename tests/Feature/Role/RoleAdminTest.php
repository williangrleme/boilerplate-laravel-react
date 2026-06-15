<?php

declare(strict_types=1);

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('lista papeis com a permissao roles index', function (): void {
    setupUserWithPermissions(['roles index']);

    $this->get('/roles')->assertOk();
});

it('cria papel com permissoes', function (): void {
    setupUserWithPermissions(['roles create']);
    Permission::findOrCreate('items index', 'web');

    $response = $this->post('/roles', [
        'name' => 'Gestor',
        'permissions' => ['items index'],
    ]);

    $this->assertSuccessRedirect($response, '/roles');

    $role = Role::findByName('Gestor', 'web');
    $this->assertTrue($role->hasPermissionTo('items index'));
});

it('bloqueia criar papel sem permissao com 403', function (): void {
    setupUserWithPermissions([]);

    $this->post('/roles', ['name' => 'X'])->assertForbidden();
});
