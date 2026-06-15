<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseUtil;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class BaseApiController extends Controller
{
    protected function sendResponse(mixed $data, string $message = ''): JsonResponse
    {
        return response()->json(ResponseUtil::makeResponse($message, $data));
    }

    /**
     * @param  array<string, array<int, string>>  $errors
     */
    protected function sendError(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json(ResponseUtil::makeError($message, $errors), $status);
    }
}
