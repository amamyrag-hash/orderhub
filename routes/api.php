<?php

use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V2\ProductController as V2ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register' , [AuthController::class , 'register']);

Route::post('/login' , [AuthController::class , 'login']);

Route::middleware(['auth:sanctum' , 'throttle:api'])->group(function(){

    Route::get('/me' , [AuthController::class , 'me']);

    Route::post('/logout' , [AuthController::class , 'logout']);


    Route::prefix('V1')->name('v1.')->group(function(){
    Route::apiResource('/products' , ProductController::class);
   });

    Route::prefix('V2')->name('v2.')->group(function(){
    Route::apiResource('/products' , V2ProductController::class);
   });
});

Route::post('/register' , [AuthController::class , 'register']);

Route::post('/login' , [AuthController::class , 'login'])->middleware('throttle:login');

Route::apiResource('orders' , OrderController::class)->only(['index' , 'store', 'show']);


