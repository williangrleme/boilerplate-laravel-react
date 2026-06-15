<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ItemApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('auth/login', [AuthApiController::class, 'login'])->name('api.auth.login');

    Route::middleware('auth:api')->group(function (): void {
        Route::get('auth/me', [AuthApiController::class, 'me'])->name('api.auth.me');
        Route::post('auth/logout', [AuthApiController::class, 'logout'])->name('api.auth.logout');

        Route::middleware('check-permission')->name('items.api.')->group(function (): void {
            Route::get('items', [ItemApiController::class, 'index'])->name('index');
            Route::post('items', [ItemApiController::class, 'store'])->name('store');
            Route::get('items/{item}', [ItemApiController::class, 'show'])->name('show');
            Route::put('items/{item}', [ItemApiController::class, 'update'])->name('update');
            Route::delete('items/{item}', [ItemApiController::class, 'destroy'])->name('destroy');
        });
    });
});
