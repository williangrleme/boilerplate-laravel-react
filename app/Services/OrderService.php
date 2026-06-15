<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BaseModel;
use App\Scopes\UserOwnedScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Keeps the `order` column contiguous within a sibling group (orderScopeFields),
 * counting only live rows.
 */
class OrderService
{
    public function setNextOrder(BaseModel $model): void
    {
        $model->setAttribute('order', $this->maxOrder($model) + 1);
    }

    public function moveToPosition(BaseModel $model, int $newOrder): void
    {
        DB::transaction(function () use ($model, $newOrder): void {
            $newOrder = max(1, min($newOrder, $this->maxOrder($model)));
            $oldOrder = (int) $model->getAttribute('order');

            if ($newOrder === $oldOrder) {
                return;
            }

            $siblings = $this->groupQuery($model)->whereKeyNot($model->getKey());

            if ($newOrder < $oldOrder) {
                (clone $siblings)->whereBetween('order', [$newOrder, $oldOrder - 1])->increment('order');
            } else {
                (clone $siblings)->whereBetween('order', [$oldOrder + 1, $newOrder])->decrement('order');
            }

            $model->setAttribute('order', $newOrder)->saveQuietly();
        });
    }

    public function reorderAfterDeletion(BaseModel $model): void
    {
        $this->groupQuery($model)
            ->where('order', '>', (int) $model->getAttribute('order'))
            ->decrement('order');
    }

    public function reassignOnRestore(BaseModel $model): void
    {
        $model->setAttribute('order', $this->maxOrder($model) + 1)->saveQuietly();
    }

    private function maxOrder(BaseModel $model): int
    {
        return (int) $this->groupQuery($model)->max('order');
    }

    /**
     * Live siblings sharing the same orderScopeFields values (owner scope bypassed,
     * because the group already pins owner_id explicitly).
     *
     * @return Builder<BaseModel>
     */
    private function groupQuery(BaseModel $model): Builder
    {
        $query = $model->newQuery()->withoutGlobalScope(UserOwnedScope::class);

        foreach ($model->orderScopeFields() as $field) {
            $query->where($field, $model->getAttribute($field));
        }

        return $query;
    }
}
