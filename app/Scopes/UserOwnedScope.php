<?php

declare(strict_types=1);

namespace App\Scopes;

use App\Models\BaseModel;
use App\Support\OwnerContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * @implements Scope<Model>
 */
class UserOwnedScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! $model instanceof BaseModel || ! $model->isUserOwned()) {
            return;
        }

        $owner = OwnerContext::current();

        if ($owner === null) {
            return;
        }

        if ($owner->can($model->permissionResource().' view-any')) {
            return;
        }

        $builder->where($model->qualifyColumn('owner_id'), $owner->getKey());
    }
}
