<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;

// Frames 1–4: Splash, Home Carousel & My Orders
Route::get('/', [HomeController::class, 'index'])->name('splash');
Route::get('/splash', [HomeController::class, 'splash'])->name('splash.direct');
Route::get('/home', [HomeController::class, 'home'])->name('home');
Route::post('/customer/save', [HomeController::class, 'saveCustomer'])->name('customer.save');
Route::get('/my-orders', [HomeController::class, 'myOrders'])->name('my-orders');

// Frames 6–7: Menu Catalog & Welcome Modal
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::post('/menu/dismiss-modal', [MenuController::class, 'dismissModal'])->name('menu.dismiss-modal');

// Frame 8: Product Detail
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Frame 9–10: Shopping Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

// Frames 11–13: Payment Selection, Details & Result
Route::get('/payment/select', [PaymentController::class, 'select'])->name('payment.select');
Route::post('/payment/proceed', [PaymentController::class, 'proceed'])->name('payment.proceed');
Route::get('/payment/detail/{code}', [PaymentController::class, 'detail'])->name('payment.detail');
Route::post('/payment/simulate/{code}', [PaymentController::class, 'simulate'])->name('payment.simulate');
Route::get('/payment/result/{code}', [PaymentController::class, 'result'])->name('payment.result');

// Frames 14–16: Order Tracking, Change Table & Completed
Route::get('/order/track/{code}', [OrderController::class, 'track'])->name('order.track');
Route::post('/order/advance/{code}', [OrderController::class, 'advanceStage'])->name('order.advance');
Route::get('/order/change-table/{code}', [OrderController::class, 'changeTable'])->name('order.change-table');
Route::post('/order/update-table/{code}', [OrderController::class, 'updateTable'])->name('order.update-table');
Route::get('/order/completed/{code}', [OrderController::class, 'completed'])->name('order.completed');
