<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateItemRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'string', 'exists:categories,id'],
            'is_active' => ['boolean'],
        ];
    }

    protected function resourceKey(): string
    {
        return 'item';
    }
}
