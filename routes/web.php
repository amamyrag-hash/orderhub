<?php

<<<<<<< HEAD
use App\Http\Controllers\DiscountController;
=======
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
>>>>>>> database
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

<<<<<<< HEAD
Route::get('/discount-demo', [DiscountController::class, 'show']);
=======
// جایگزین موقت چون صفحه‌ی لاگین ندارید (auth برای مهمان به route('login') ریدایرکت می‌کند)
Route::get('/login', fn () => response('Login required', 401))->name('login');

Route::middleware('auth')->group(function () {

    // محصولات
    Route::resource('products', ProductController::class)->only(['index'])
        ->middleware('can:viewAny,'.Product::class);
    Route::resource('products', ProductController::class)->only(['create', 'store'])
        ->middleware('can:create,'.Product::class);
    Route::resource('products', ProductController::class)->only(['edit', 'update'])
        ->middleware('can:update,product');
    Route::resource('products', ProductController::class)->only(['destroy'])
        ->middleware('can:delete,product');

    // سفارش‌ها
    Route::get('/orders', [OrderController::class, 'index'])->can('viewAny', Order::class);
    Route::post('/orders', [OrderController::class, 'store'])->can('create', Order::class);
    Route::get('/orders/{order}', [OrderController::class, 'show'])->can('view', 'order');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->can('update', 'order');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->can('delete', 'order');
});

// پنل ادمین (Gate)
Route::middleware(['auth', 'can:access-admin-panel'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', fn () => response()->json(['message' => 'پنل ادمین']));
    });

Route::get('category', function () {
    $categories = Category::withCount('products')->get();
    foreach ($categories as $category) {
        echo $category->name.':'.$category->products_count;
    }
});
>>>>>>> database
