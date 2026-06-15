<?php

declare(strict_types=1);

namespace App\Helpers;

class ResponseUtil
{
    /**
     * @return array<string, mixed>
     */
    public static function makeResponse(string $message, mixed $data): array
    {
        return [
            'success' => true,
            'data' => $data,
            'message' => $message,
        ];
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     * @return array<string, mixed>
     */
    public static function makeError(string $message, array $errors = []): array
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== []) {
            $response['errors'] = $errors;
        }

        return $response;
    }
}
