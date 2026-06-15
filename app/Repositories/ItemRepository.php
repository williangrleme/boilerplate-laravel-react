<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Item;

/**
 * @extends BaseRepository<Item>
 */
class ItemRepository extends BaseRepository
{
    /**
     * @var list<string>
     */
    protected array $fieldSearchable = ['name'];

    /**
     * @return class-string<Item>
     */
    protected function model(): string
    {
        return Item::class;
    }
}
