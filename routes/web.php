<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| CUSTOMER WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

// Frames 1–4: Splash, Home Showcase & My Orders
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
Route::get('/order/status/{code}', [OrderController::class, 'status'])->name('order.status');
Route::post('/order/advance/{code}', [OrderController::class, 'advanceStage'])->name('order.advance');
Route::get('/order/change-table/{code}', [OrderController::class, 'changeTable'])->name('order.change-table');
Route::post('/order/update-table/{code}', [OrderController::class, 'updateTable'])->name('order.update-table');
Route::get('/order/completed/{code}', [OrderController::class, 'completed'])->name('order.completed');

/*
|--------------------------------------------------------------------------
| STAFF AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| CASHIER POS CONSOLE (ROLE: cashier, admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:cashier,admin'])->prefix('cashier')->group(function () {
    Route::get('/', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('/shift/open', [CashierController::class, 'openShift'])->name('cashier.shift.open');
    Route::post('/shift/close', [CashierController::class, 'closeShift'])->name('cashier.shift.close');
    Route::post('/direct-order', [CashierController::class, 'submitDirectOrder'])->name('cashier.direct-order');
    Route::get('/orders', [CashierController::class, 'orders'])->name('cashier.orders');
    Route::post('/orders/{id}/confirm-payment', [CashierController::class, 'confirmPayment'])->name('cashier.orders.confirm-payment');
    Route::post('/orders/{id}/update-status', [CashierController::class, 'updateStatus'])->name('cashier.orders.update-status');
    Route::get('/orders/{id}/print', [CashierController::class, 'printReceipt'])->name('cashier.orders.print');
    Route::get('/tables', [CashierController::class, 'tables'])->name('cashier.tables');
});

/*
|--------------------------------------------------------------------------
| ADMIN MANAGEMENT DASHBOARD (ROLE: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Master Menu & Product Options
    Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::post('/menu/store', [AdminController::class, 'storeProduct'])->name('admin.menu.store');
    Route::post('/menu/update/{id}', [AdminController::class, 'updateProduct'])->name('admin.menu.update');
    Route::post('/menu/toggle/{id}', [AdminController::class, 'toggleProduct'])->name('admin.menu.toggle');
    Route::delete('/menu/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.menu.delete');
    Route::post('/menu/{id}/options', [AdminController::class, 'storeProductOption'])->name('admin.menu.options.store');
    Route::delete('/menu/options/{optionId}', [AdminController::class, 'deleteProductOption'])->name('admin.menu.options.delete');

    // Categories & Subcategories
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories/sub/store', [AdminController::class, 'storeSubcategory'])->name('admin.categories.sub.store');
    Route::delete('/categories/sub/{id}', [AdminController::class, 'deleteSubcategory'])->name('admin.categories.sub.delete');

    // Master Tables & QR Generator
    Route::get('/tables', [AdminController::class, 'tables'])->name('admin.tables');
    Route::post('/tables/store', [AdminController::class, 'storeTable'])->name('admin.tables.store');
    Route::post('/tables/toggle/{id}', [AdminController::class, 'toggleTable'])->name('admin.tables.toggle');
    Route::delete('/tables/delete/{id}', [AdminController::class, 'deleteTable'])->name('admin.tables.delete');
    Route::get('/tables/{id}/print-qr', [AdminController::class, 'printTableQr'])->name('admin.tables.print-qr');

    // Sales Reports & Cashier Shift Audit
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/reports/export', [AdminController::class, 'exportCsv'])->name('admin.reports.export');

    // Staff Management
    Route::get('/staff', [AdminController::class, 'staff'])->name('admin.staff');
    Route::post('/staff/store', [AdminController::class, 'storeStaff'])->name('admin.staff.store');
    Route::post('/staff/toggle/{id}', [AdminController::class, 'toggleStaff'])->name('admin.staff.toggle');
    Route::post('/staff/reset-password/{id}', [AdminController::class, 'resetStaffPassword'])->name('admin.staff.reset-password');

    // Store & Custom Tax Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings/update', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
});
