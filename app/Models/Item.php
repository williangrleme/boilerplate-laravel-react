<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string $id
 * @property int $owner_id
 * @property string $name
 * @property string|null $description
 * @property bool $is_active
 */
class Item extends BaseModel
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    protected bool $isUserOwned = true;

    /**
     * @var list<string>
     */
    protected $fillable = ['name', 'description', 'is_active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
