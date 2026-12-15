<?php

use App\Http\Controllers\Api\Authcontroller;
use App\Http\Controllers\Api\Shop\CartController;
use App\Http\Controllers\Api\Shop\CatalogController;
use App\Http\Controllers\Api\Shop\CheckoutController;
use App\Http\Controllers\Api\Shop\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('shop')->name('api.shop.')->group(function (): void {
    Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
    Route::get('/categories', [CatalogController::class, 'categories'])->name('categories.index');
    Route::get('/products/{product:slug}', [CatalogController::class, 'show'])->name('products.show');

    Route::middleware(['auth', 'can:place-orders'])->group(function (): void {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
        Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
        Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');
         Route::post('/login', [AuthController::class, 'logout'])->name('api.logout');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });
})->middleware('throttle:30,1');


Route::middleware(['guest','throttle:5,1'])->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->name('api.register');    
    Route::post('/login', [AuthController::class, 'login'])->name('api.login');
});
