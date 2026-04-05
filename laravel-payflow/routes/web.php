<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Products listing
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// Checkout
Route::get('/checkout/{product}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{product}', [CheckoutController::class, 'process'])->name('checkout.process');

// PayPal payment
Route::get('/payment/{order}/pay', [PayPalController::class, 'pay'])->name('payment.pay');
Route::get('/payment/{order}/success', [PayPalController::class, 'success'])->name('payment.success');
Route::get('/payment/{order}/cancel', [PayPalController::class, 'cancel'])->name('payment.cancel');

// Order confirmation
Route::get('/order/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
