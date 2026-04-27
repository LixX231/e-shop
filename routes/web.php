<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ThemeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products',[ProductController::class, 'index'])
            ->name('products.index');


Route::get('/products/create',[ProductController::class, 'create'])
            ->name('products.create');

Route::post('/products',[ProductController::class,'store'])
            ->name('products.store');

Route::get('/products/{product:slug}',[ProductController::class,'show'])
            ->name('products.show');

Route::get('/products/{product:slug}/edit',[ProductController::class,'edit'])
            ->name('products.edit');

Route::put('/products/{product}',[ProductController::class, 'update'])
            ->name('products.update');


Route::delete('/products/{product}',[ProductController::class,'destroy'])
            ->name('products.destroy');

// 1. Список всех категорий
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

// 2. Страница товаров конкретной категории 
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::post('/theme/toggle', [ThemeController::class, 'toggle'])->name('theme.toggle');

Route::post('/order/add-item', [OrderController::class, 'addItem'])->name('order.add-item');

Route::get('/clean-session', function() {
    session()->flush();
    return redirect()->back();
});

Route::get('/orders/show',[OrderController::class, 'show'])
        ->name('orders.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
