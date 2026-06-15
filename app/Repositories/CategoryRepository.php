<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Collection;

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

    /**
     * @return Collection<int, array{id: string, name: string}>
     */
    public function options(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(static fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])
            ->values();
    }
}
