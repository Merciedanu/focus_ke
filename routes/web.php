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
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\PaymentController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/api/product-stock/{id}', [ProductController::class, 'getStock'])->name('api.product.stock');

// ==================== STUDENT REGISTRATION ====================
Route::get('/register/student', [StudentRegisterController::class, 'showForm'])->name('register.student');
Route::post('/register/student', [StudentRegisterController::class, 'register'])->name('register.student.store');

// ==================== ASSOCIATE REGISTRATION ====================
Route::get('/register/associate', [AssociateRegisterController::class, 'showForm'])->name('register.associate');
Route::post('/register/associate', [AssociateRegisterController::class, 'register'])->name('register.associate.store');

// ==================== LOGIN ROUTES ====================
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

// ==================== API ROUTES FOR REAL-TIME STOCK ====================
Route::post('/api/stock/batch', [StockController::class, 'getMultipleStocks'])->name('api.stock.batch');
Route::get('/api/stock/{id}', [StockController::class, 'getStock'])->name('api.stock.single');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ==================== STUDENT ROUTES ====================
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    // Dashboard & Orders
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [DashboardController::class, 'orderDetails'])->name('orders.show');

    // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/upload-picture', [DashboardController::class, 'uploadPicture'])->name('profile.upload-picture');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/count', [CartController::class, 'getCount'])->name('cart.count');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout & Payments
    Route::get('/checkout', [DashboardController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [DashboardController::class, 'processCheckout'])->name('checkout.process');
    Route::post('/payments/{orderId}', [DashboardController::class, 'makePayment'])->name('payments.make');
});

// ==================== M-PESA PAYMENT ROUTES (Outside debug condition) ====================
Route::middleware(['auth'])->group(function () {
    // M-PESA Payment Routes
    Route::post('/payments/mpesa/initiate/{orderId}', [PaymentController::class, 'initiateMpesaPayment'])->name('payments.mpesa.initiate');
    Route::get('/payments/mpesa/status/{transactionId}', [PaymentController::class, 'checkPaymentStatus'])->name('payments.mpesa.status');
    Route::post('/payments/mpesa/retry/{transactionId}', [PaymentController::class, 'retryPayment'])->name('payments.mpesa.retry');
});

// ==================== ASSOCIATE ROUTES ====================
Route::middleware(['auth', 'associate'])->prefix('associate')->name('associate.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Associate\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [App\Http\Controllers\Associate\DashboardController::class, 'products'])->name('products');
    Route::get('/orders', [App\Http\Controllers\Associate\DashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [App\Http\Controllers\Associate\DashboardController::class, 'orderDetails'])->name('orders.show');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Associate\DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\Associate\DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\Associate\DashboardController::class, 'uploadPicture'])->name('profile.upload-picture');

    // Cart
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

// ==================== CMF ROUTES ====================
Route::middleware(['auth', 'cmf'])->prefix('cmf')->name('cmf.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Cmf\DashboardController::class, 'index'])->name('dashboard');

    // Student Management
    Route::get('/students', [App\Http\Controllers\Cmf\DashboardController::class, 'students'])->name('students');
    Route::get('/students/{id}', [App\Http\Controllers\Cmf\DashboardController::class, 'studentDetails'])->name('student-details');
    Route::delete('/students/{id}/delete', [App\Http\Controllers\Cmf\DashboardController::class, 'deleteStudent'])->name('student-delete');

    // Order Management
    Route::post('/approve-order/{orderId}', [App\Http\Controllers\Cmf\DashboardController::class, 'approveOrder'])->name('approve-order');
    Route::post('/reject-order/{orderId}', [App\Http\Controllers\Cmf\DashboardController::class, 'rejectOrder'])->name('reject-order');
    Route::post('/confirm-pickup/{orderId}', [App\Http\Controllers\Cmf\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
    Route::get('/pending-approvals', [App\Http\Controllers\Cmf\DashboardController::class, 'pendingApprovals'])->name('pending-approvals');
    Route::get('/pickup-list', [App\Http\Controllers\Cmf\DashboardController::class, 'pickupList'])->name('pickup-list');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Cmf\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\Cmf\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\Cmf\ProfileController::class, 'uploadPicture'])->name('profile.upload-picture');
});

// ==================== STEM ROUTES ====================
Route::middleware(['auth', 'stem'])->prefix('stem')->name('stem.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Stem\DashboardController::class, 'index'])->name('dashboard');

    // Student Management
    Route::get('/students', [App\Http\Controllers\Stem\DashboardController::class, 'students'])->name('students');
    Route::get('/students/{id}', [App\Http\Controllers\Stem\DashboardController::class, 'studentDetails'])->name('student-details');
    Route::delete('/students/{id}/delete', [App\Http\Controllers\Stem\DashboardController::class, 'deleteStudent'])->name('student-delete');

    // Order Management
    Route::post('/approve-order/{orderId}', [App\Http\Controllers\Stem\DashboardController::class, 'approveOrder'])->name('approve-order');
    Route::post('/reject-order/{orderId}', [App\Http\Controllers\Stem\DashboardController::class, 'rejectOrder'])->name('reject-order');
    Route::post('/confirm-pickup/{orderId}', [App\Http\Controllers\Stem\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
    Route::get('/pending-approvals', [App\Http\Controllers\Stem\DashboardController::class, 'pendingApprovals'])->name('pending-approvals');
    Route::get('/pickup-list', [App\Http\Controllers\Stem\DashboardController::class, 'pickupList'])->name('pickup-list');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Stem\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\Stem\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\Stem\ProfileController::class, 'uploadPicture'])->name('profile.upload-picture');
});

// ==================== TATUA STAFF ROUTES ====================
Route::middleware(['auth', 'tatua_staff'])->prefix('tatua')->name('tatua.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stock-management', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'stockManagement'])->name('stock.management');
    Route::get('/pickups', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'pickups'])->name('pickups');

    // Stock Updates
    Route::post('/update-stock/{productId}', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'updateStock'])->name('update-stock');
    Route::post('/confirm-pickup/{orderItemId}', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
    Route::get('/low-stock-count', [App\Http\Controllers\TatuaStaff\DashboardController::class, 'getLowStockCount'])->name('low-stock-count');

    // Product Management
    Route::get('/products', [App\Http\Controllers\TatuaStaff\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\TatuaStaff\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\TatuaStaff\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\TatuaStaff\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\TatuaStaff\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\TatuaStaff\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\TatuaStaff\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('/products/{product}/stock', [App\Http\Controllers\TatuaStaff\ProductController::class, 'stock'])->name('products.stock');
    Route::post('/products/{product}/add-stock', [App\Http\Controllers\TatuaStaff\ProductController::class, 'addStock'])->name('products.add-stock');

    // Profile
    Route::get('/profile', [App\Http\Controllers\TatuaStaff\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\TatuaStaff\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\TatuaStaff\ProfileController::class, 'uploadPicture'])->name('profile.upload-picture');
});

// ==================== BOOKSTALLS STAFF ROUTES ====================
Route::middleware(['auth', 'bookstalls_staff'])->prefix('bookstalls')->name('bookstalls.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stock-management', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'stockManagement'])->name('stock.management');
    Route::get('/pickups', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'pickups'])->name('pickups');

    // Stock Updates
    Route::post('/update-stock/{productId}', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'updateStock'])->name('update-stock');
    Route::post('/confirm-pickup/{orderItemId}', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'confirmPickup'])->name('confirm-pickup');
    Route::get('/low-stock-count', [App\Http\Controllers\BookstallsStaff\DashboardController::class, 'getLowStockCount'])->name('low-stock-count');

    // Product Management
    Route::get('/products', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('/products/{product}/stock', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'stock'])->name('products.stock');
    Route::post('/products/{product}/add-stock', [App\Http\Controllers\BookstallsStaff\ProductController::class, 'addStock'])->name('products.add-stock');

    // Profile
    Route::get('/profile', [App\Http\Controllers\BookstallsStaff\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\BookstallsStaff\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\BookstallsStaff\ProfileController::class, 'uploadPicture'])->name('profile.upload-picture');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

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

    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-picture', [App\Http\Controllers\Admin\ProfileController::class, 'uploadPicture'])->name('profile.upload-picture');

    // Logo & Branding Settings
    Route::get('/logo', [App\Http\Controllers\Admin\LogoController::class, 'index'])->name('logo.index');
    Route::post('/logo/upload', [App\Http\Controllers\Admin\LogoController::class, 'uploadLogo'])->name('logo.upload');
    Route::delete('/logo/remove', [App\Http\Controllers\Admin\LogoController::class, 'removeLogo'])->name('logo.remove');
    Route::post('/favicon/upload', [App\Http\Controllers\Admin\LogoController::class, 'uploadFavicon'])->name('favicon.upload');
    Route::delete('/favicon/remove', [App\Http\Controllers\Admin\LogoController::class, 'removeFavicon'])->name('favicon.remove');
    Route::post('/site-name/update', [App\Http\Controllers\Admin\LogoController::class, 'updateSiteName'])->name('site-name.update');
});

// ==================== M-PESA API CALLBACK ROUTES (Public for Safaricom) ====================
Route::post('/api/mpesa/callback', [PaymentController::class, 'mpesaCallback'])->name('api.mpesa.callback');
Route::post('/api/mpesa/timeout', [PaymentController::class, 'mpesaTimeout'])->name('api.mpesa.timeout');

// ==================== DEBUG ROUTE (Local Only) ====================
if (app()->environment('local')) {
    Route::get('/debug', function () {
        $debugInfo = [
            'APP_ENV' => env('APP_ENV'),
            'APP_DEBUG' => env('APP_DEBUG'),
            'PHP Version' => phpversion(),
            'Laravel Version' => app()->version(),
            'Database Connection' => DB::connection()->getPdo() ? 'Connected' : 'Failed',
            'Database Name' => DB::connection()->getDatabaseName(),
            'Session Driver' => config('session.driver'),
            'Cache Driver' => config('cache.default'),
            'Queue Driver' => config('queue.default'),
            'Mail Driver' => config('mail.default'),
        ];

        return response()->json($debugInfo);
    });
}
