<?php

declare(strict_types=1);

use App\Http\Controllers\Web\ItemController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'check-permission'])->group(function (): void {
    Route::resource('items', ItemController::class)->except('show');
    Route::patch('items/{item}/move', [ItemController::class, 'move'])->name('items.move');
    Route::patch('items/{item}/active', [ItemController::class, 'active'])->name('items.active');
});
