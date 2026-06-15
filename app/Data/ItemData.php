<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

class ItemData extends Data
{
    public function __construct(
        public string $name,
        public ?string $description = null,
        public ?string $category_id = null,
        public bool $is_active = true,
    ) {}
}
