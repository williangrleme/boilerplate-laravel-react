<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\BaseModel;
use App\Models\User;
use App\Scopes\UserOwnedScope;
use App\Support\OwnerContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

trait BelongsToUser
{
    public static function bootBelongsToUser(): void
    {
        static::addGlobalScope(new UserOwnedScope);

        static::creating(function (BaseModel $model): void {
            if (! $model->isUserOwned() || $model->getAttribute('owner_id') !== null) {
                return;
            }

            $ownerId = OwnerContext::id();

            if ($ownerId === null) {
                throw new RuntimeException(sprintf('Cannot persist [%s]: no owner resolved.', $model::class));
            }

            $model->setAttribute('owner_id', $ownerId);
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
