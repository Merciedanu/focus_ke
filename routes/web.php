<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\StudentRegisterController;
use App\Http\Controllers\AssociateRegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\CartController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// ==================== STUDENT REGISTRATION ====================
Route::get('/register/student', [StudentRegisterController::class, 'showForm'])->name('register.student');
Route::post('/register/student', [StudentRegisterController::class, 'register'])->name('register.student.store');

// ==================== ASSOCIATE REGISTRATION ====================
Route::get('/register/associate', [AssociateRegisterController::class, 'showForm'])->name('register.associate');
Route::post('/register/associate', [AssociateRegisterController::class, 'register'])->name('register.associate.store');

// ==================== LOGIN ROUTES (FIXED) ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

// ==================== FORGOT PASSWORD ====================
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ==================== STUDENT ROUTES ====================
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Order Routes
    Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [DashboardController::class, 'orderDetails'])->name('orders.show');

    // Profile Routes
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/upload-picture', [DashboardController::class, 'uploadPicture'])->name('profile.upload-picture');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/count', [CartController::class, 'getCount'])->name('cart.count');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout Routes
    Route::get('/checkout', [DashboardController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [DashboardController::class, 'processCheckout'])->name('checkout.process');

    // Payment Routes
    Route::post('/payments/{orderId}', [DashboardController::class, 'makePayment'])->name('payments.make');
});

// Associate Cart Routes
Route::middleware(['auth', 'associate'])->prefix('associate')->name('associate.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Associate\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [App\Http\Controllers\Associate\DashboardController::class, 'products'])->name('products');
    Route::get('/orders', [App\Http\Controllers\Associate\DashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [App\Http\Controllers\Associate\DashboardController::class, 'orderDetails'])->name('orders.show');
    Route::get('/profile', [App\Http\Controllers\Associate\DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Associate\DashboardController::class, 'updateProfile'])->name('profile.update');

    // Cart routes for associate
    Route::get('/cart', [App\Http\Controllers\Associate\CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [App\Http\Controllers\Associate\CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/count', [App\Http\Controllers\Associate\CartController::class, 'getCount'])->name('cart.count');
    Route::delete('/cart/remove/{id}', [App\Http\Controllers\Associate\CartController::class, 'remove'])->name('cart.remove');
    Route::put('/cart/update/{id}', [App\Http\Controllers\Associate\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/clear', [App\Http\Controllers\Associate\CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout', [App\Http\Controllers\Associate\OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [App\Http\Controllers\Associate\OrderController::class, 'placeOrder'])->name('checkout.place');
});

// STEM Routes
Route::middleware(['auth', 'stem'])->prefix('stem')->name('stem.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Stem\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/approve-order/{orderId}', [App\Http\Controllers\Stem\DashboardController::class, 'approveOrder'])->name('approve-order');
    Route::post('/confirm-pickup/{orderId}', [App\Http\Controllers\Stem\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
});

// TATUA Staff Routes
Route::middleware(['auth', 'tatua_staff'])->prefix('tatua')->name('tatua.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/update-stock/{productId}', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'updateStock'])->name('update-stock');
    Route::post('/confirm-pickup/{orderItemId}', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
});


// ==================== BOOKSTALLS STAFF ROUTES ====================
Route::middleware(['auth', 'bookstalls_staff'])->prefix('bookstalls')->name('bookstalls.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stock', [App\Http\Controllers\BookstallsStaff\StockController::class, 'index'])->name('stock');
    Route::post('/stock/update', [App\Http\Controllers\BookstallsStaff\StockController::class, 'update'])->name('stock.update');
    Route::get('/pickup-requests', [App\Http\Controllers\BookstallsStaff\PickupController::class, 'index'])->name('pickup-requests');
    Route::post('/pickup-confirm/{order}', [App\Http\Controllers\BookstallsStaff\PickupController::class, 'confirm'])->name('pickup-confirm');
    Route::get('/low-stock-alerts', [App\Http\Controllers\BookstallsStaff\AlertController::class, 'index'])->name('low-stock-alerts');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Product Management
    Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{product}/stock', [App\Http\Controllers\Admin\ProductController::class, 'stock'])->name('products.stock');
    Route::post('/products/{product}/add-stock', [App\Http\Controllers\Admin\ProductController::class, 'addStock'])->name('products.add-stock');
    Route::post('/products/{product}/adjust-stock', [App\Http\Controllers\Admin\ProductController::class, 'adjustStock'])->name('products.adjust-stock');
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('/products/bulk-delete', [App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');

    // Order Management
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/cancel', [App\Http\Controllers\Admin\OrderController::class, 'cancel'])->name('orders.cancel');

    // User Management
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
});
