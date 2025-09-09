<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ApiDocsController;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/cart/items', [CartController::class, 'add'])->name('carts-items.add');
Route::delete('/cart/items/{product}', [CartController::class, 'remove'])->name('carts-items.delete');
Route::post('/checkout', CheckoutController::class)->middleware('throttle:checkout')->name('checkout');

Route::get('/docs', [ApiDocsController::class, 'showJson'])->name('api.docs.json');
