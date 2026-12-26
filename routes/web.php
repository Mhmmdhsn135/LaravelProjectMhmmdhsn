<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [\App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cart}', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

// 👇 سیستم ورود با ایمیل و کد یکبار مصرف (بدون رمز عبور)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login/send-code', [AuthController::class, 'sendCode'])->name('login.send-code');
Route::get('/login/verify', [AuthController::class, 'showVerifyForm'])->name('login.verify');
Route::post('/login/verify', [AuthController::class, 'verifyCode'])->name('login.verify.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // کیف پول
    Route::get('/wallet', [\App\Http\Controllers\WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/charge', [\App\Http\Controllers\WalletController::class, 'charge'])->name('wallet.charge');

    // سفارش
    Route::get('/checkout', [\App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [\App\Http\Controllers\OrderController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success', [\App\Http\Controllers\OrderController::class, 'success'])->name('orders.success');
    Route::get('/my-orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
});

// تخفیف
Route::get('/discounts', [\App\Http\Controllers\ProductController::class, 'discounts'])->name('products.discounts');

// صفحات ثابت (Static Pages)
Route::get('/how-to-order', [\App\Http\Controllers\HomeController::class, 'howToOrder'])->name('pages.how-to-order');
Route::get('/shipping', [\App\Http\Controllers\HomeController::class, 'shipping'])->name('pages.shipping');
Route::get('/returns', [\App\Http\Controllers\HomeController::class, 'returns'])->name('pages.returns');
Route::get('/faq', [\App\Http\Controllers\HomeController::class, 'faq'])->name('pages.faq');
Route::get('/contact', [\App\Http\Controllers\HomeController::class, 'contact'])->name('pages.contact');
Route::get('/about', [\App\Http\Controllers\HomeController::class, 'about'])->name('pages.about');

// ادمین
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except('show');

    Route::delete('product-images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('product-images.destroy');

    // ★ مسیر مرتب‌سازی بنرها (باید قبل از resource banners باشد)
    Route::post('banners/reorder', [\App\Http\Controllers\Admin\BannerController::class, 'reorder'])->name('banners.reorder');
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except('show');

    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::patch('users/{user}/toggle-admin', [\App\Http\Controllers\Admin\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::patch('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::get('wallets', [\App\Http\Controllers\Admin\WalletController::class, 'index'])->name('wallets.index');
    Route::get('wallets/{wallet}/transactions', [\App\Http\Controllers\Admin\WalletController::class, 'transactions'])->name('wallets.transactions');
    Route::post('wallets/{wallet}/adjust', [\App\Http\Controllers\Admin\WalletController::class, 'adjust'])->name('wallets.adjust');

    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');

    Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
});
