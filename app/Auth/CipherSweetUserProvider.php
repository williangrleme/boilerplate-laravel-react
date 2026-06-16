<?php

declare(strict_types=1);

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Resolves users by the encrypted e-mail through its blind index, so JWT and
 * session login keep working after the e-mail column is CipherSweet-encrypted.
 */
class CipherSweetUserProvider extends EloquentUserProvider
{
    /**
     * @param  array<string, mixed>  $credentials
     */
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        if (! isset($credentials['email']) || ! is_string($credentials['email'])) {
            return parent::retrieveByCredentials($credentials);
        }

        /** @var User $model */
        $model = $this->createModel();

        return $model->newQuery()
            ->whereBlind('email', 'email_index', $credentials['email'])
            ->first();
    }
}
