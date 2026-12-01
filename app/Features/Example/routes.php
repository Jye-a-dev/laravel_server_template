<?php

declare(strict_types=1);

use App\Features\Example\Http\Controllers\ExampleController;
use Illuminate\Support\Facades\Route;

Route::prefix('examples')->group(static function (): void {
    Route::get('/', [ExampleController::class, 'index']);
    Route::post('/', [ExampleController::class, 'store']);
    Route::get('/{id}', [ExampleController::class, 'show']);
    Route::patch('/{id}', [ExampleController::class, 'update']);
    Route::delete('/{id}', [ExampleController::class, 'destroy']);
});
