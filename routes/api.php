<?php

use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V2\ProductController as V2ProductController;
use App\Http\Controllers\AuthController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('v1')->name('v1.')->group(function () {
        Route::apiResource('/products', ProductController::class)->only(['index' , 'show']);
        Route::apiResource('/products' , ProductController::class)->only(['store'])->middleware('can:create,product');
        Route::apiResource('/products', ProductController::class)->only(['update'])
            ->middleware('can:update,product');
        Route::apiResource('/products', ProductController::class)->only(['destroy'])
            ->middleware('can:delete,product');
    });

    Route::prefix('v2')->name('v2.')->group(function () {
        Route::apiResource('/products', V2ProductController::class);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->can('viewAny', Order::class);
    Route::post('/orders', [OrderController::class, 'store'])->can('create', Order::class);
    Route::get('/orders/{order}', [OrderController::class, 'show'])->can('view', 'order');
});
