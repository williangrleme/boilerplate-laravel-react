<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization is enforced by the check-permission middleware.
        return true;
    }

    /**
     * Localized attribute names from lang/{locale}/models/{resource}.php.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = trans("models/{$this->resourceKey()}.attributes");

        return is_array($attributes) ? $attributes : [];
    }

    abstract protected function resourceKey(): string;
}
