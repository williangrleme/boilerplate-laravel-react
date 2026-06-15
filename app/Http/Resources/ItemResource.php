<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemResource extends BaseResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Item $item */
        $item = $this->resource;

        return [
            ...parent::toArray($request),
            'category_id' => $item->category_id,
            'name' => $item->name,
            'description' => $item->description,
            'order' => $item->order,
        ];
    }
}
