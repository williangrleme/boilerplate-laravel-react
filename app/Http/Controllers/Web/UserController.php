<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends BaseController
{
    public function index(Request $request): Response
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where('name', 'ilike', '%'.$request->string('search')->toString().'%');
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return $this->render('user/index', [
            'users' => UserResource::collection($users),
            'filters' => ['search' => $request->string('search')->toString()],
        ]);
    }

    public function create(): Response
    {
        return $this->render('user/create', ['roles' => $this->roleOptions()]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'cpf' => $data['cpf'] ?? null,
            'mobile_number' => $data['mobile_number'] ?? null,
            'password' => $data['password'],
        ]);

        $user->syncRoles($data['roles'] ?? []);

        return $this->redirectToRoute('users.index');
    }

    public function edit(User $user): Response
    {
        return $this->render('user/edit', [
            'user' => UserResource::make($user)->resolve(),
            'roles' => $this->roleOptions(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'cpf' => $data['cpf'] ?? null,
            'mobile_number' => $data['mobile_number'] ?? null,
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
        $user->syncRoles($data['roles'] ?? []);

        return $this->redirectToRoute('users.index');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return $this->redirectToRoute('users.index');
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function roleOptions(): array
    {
        return Role::query()
            ->orderBy('name')
            ->get()
            ->map(static fn (Role $role): array => ['value' => $role->name, 'label' => $role->name])
            ->all();
    }
}
