<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Item;
use App\Repositories\ItemRepository;

/**
 * @extends BaseService<Item>
 */
class ItemService extends BaseService
{
    public function __construct(private readonly ItemRepository $repository) {}

    protected function repo(): ItemRepository
    {
        return $this->repository;
    }
}
