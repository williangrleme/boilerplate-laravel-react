<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\BaseModel;
use App\Services\OrderService;

trait Sortable
{
    public static function bootSortable(): void
    {
        static::creating(function (BaseModel $model): void {
            app(OrderService::class)->setNextOrder($model);
        });

        static::deleted(function (BaseModel $model): void {
            app(OrderService::class)->reorderAfterDeletion($model);
        });

        static::restored(function (BaseModel $model): void {
            app(OrderService::class)->reassignOnRestore($model);
        });
    }
}
