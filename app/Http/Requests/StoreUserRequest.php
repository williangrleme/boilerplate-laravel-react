<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use Spatie\LaravelCipherSweet\Rules\EncryptedUniqueRule;

class StoreUserRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', new EncryptedUniqueRule(User::class, 'email_index')],
            'cpf' => ['nullable', 'string', 'max:20', new EncryptedUniqueRule(User::class, 'cpf_index')],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }

    protected function resourceKey(): string
    {
        return 'user';
    }
}
