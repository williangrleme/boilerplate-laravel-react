<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\BaseModel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class BaseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BaseModel $model */
        $model = $this->resource;

        return [
            'id' => $model->getKey(),
            'is_active' => $model->getAttribute('is_active'),
            'created_at' => $model->created_at?->toIso8601String(),
            'updated_at' => $model->updated_at?->toIso8601String(),
            'deleted_at' => $model->deleted_at?->toIso8601String(),
        ];
    }
}
