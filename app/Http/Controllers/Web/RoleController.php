<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends BaseController
{
    public function index(): Response
    {
        $roles = Role::query()->with('permissions')->orderBy('name')->get();

        return $this->render('role/index', [
            'roles' => RoleResource::collection($roles),
        ]);
    }

    public function create(): Response
    {
        return $this->render('role/create', ['permissions' => $this->permissionOptions()]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $role = Role::create(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return $this->redirectToRoute('roles.index');
    }

    public function edit(Role $role): Response
    {
        $role->load('permissions');

        return $this->render('role/edit', [
            'role' => RoleResource::make($role)->resolve(),
            'permissions' => $this->permissionOptions(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return $this->redirectToRoute('roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $role->delete();

        return $this->redirectToRoute('roles.index');
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function permissionOptions(): array
    {
        return Permission::query()
            ->orderBy('name')
            ->get()
            ->map(static fn (Permission $permission): array => ['value' => $permission->name, 'label' => $permission->name])
            ->all();
    }
}
