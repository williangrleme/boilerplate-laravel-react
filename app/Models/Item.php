<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Sortable;
use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property int $owner_id
 * @property string|null $category_id
 * @property string $name
 * @property string|null $description
 * @property bool $is_active
 * @property int $order
 */
class Item extends BaseModel
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    use Sortable;

    protected bool $isUserOwned = true;

    /**
     * @var list<string>
     */
    protected $fillable = ['category_id', 'name', 'description', 'is_active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return list<string>
     */
    public function orderScopeFields(): array
    {
        return ['owner_id', 'category_id'];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
