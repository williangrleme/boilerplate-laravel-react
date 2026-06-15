<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Spatie\LaravelCipherSweet\Rules\EncryptedUniqueRule;

class UpdateUserRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'cpf' => ['nullable', 'string', 'max:20', (new EncryptedUniqueRule(User::class, 'cpf_index'))->ignore($user)],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }

    protected function resourceKey(): string
    {
        return 'user';
    }
}
