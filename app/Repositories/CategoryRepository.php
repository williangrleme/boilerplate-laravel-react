<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;

/**
 * @extends BaseRepository<Category>
 */
class CategoryRepository extends BaseRepository
{
    /**
     * @var list<string>
     */
    protected array $fieldSearchable = ['name'];

    /**
     * @return class-string<Category>
     */
    protected function model(): string
    {
        return Category::class;
    }
}
