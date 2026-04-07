<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\Auth\AssociateRegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\CartController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// ==================== STUDENT REGISTRATION ====================
Route::get('/register/student', [StudentRegisterController::class, 'showForm'])->name('register.student');
Route::post('/register/student', [StudentRegisterController::class, 'register']);

// ==================== ASSOCIATE REGISTRATION ====================
Route::get('/register/associate', [AssociateRegisterController::class, 'showForm'])->name('register.associate');
Route::post('/register/associate', [AssociateRegisterController::class, 'register']);

// ==================== LOGIN ====================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// ==================== FORGOT PASSWORD ====================
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


    // Student Routes
    Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [DashboardController::class, 'orderDetails'])->name('orders.show');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/checkout', [DashboardController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [DashboardController::class, 'processCheckout'])->name('checkout.process');
        Route::post('/payments/{orderId}', [DashboardController::class, 'makePayment'])->name('payments.make');

        // Cart Routes
        Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
        Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    });

    // Associate Routes
    Route::middleware(['auth', 'associate'])->prefix('associate')->name('associate.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Associate\DashboardController::class, 'index'])->name('dashboard');
    });

    // STEM Routes
    Route::middleware(['auth', 'stem'])->prefix('stem')->name('stem.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Stem\DashboardController::class, 'index'])->name('dashboard');
    });

    // CMF Routes
    Route::middleware(['auth', 'cmf'])->prefix('cmf')->name('cmf.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Cmf\DashboardController::class, 'index'])->name('dashboard');
    });

    // TATUA Staff Routes
    Route::middleware(['tatua_staff'])->prefix('tatua')->name('tatua.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'index'])->name('dashboard');
    });

    // Bookstalls Staff Routes
    Route::middleware(['bookstalls_staff'])->prefix('bookstalls')->name('bookstalls.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'index'])->name('dashboard');
    });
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
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        // ... existing routes ...

        // Temporary categories route (remove when implemented)
        Route::get('/categories', function () {
            return redirect()->route('admin.dashboard')->with('info', 'Categories management coming soon!');
        })->name('categories.index');

        Route::get('/categories/create', function () {
            return redirect()->route('admin.dashboard')->with('info', 'Categories management coming soon!');
        })->name('categories.create');
    });
    // Add to routes/web.php in admin group

    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
});
