<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\Auth\AssociateRegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Associate\DashboardController as AssociateDashboardController;
use App\Http\Controllers\Stem\DashboardController as StemDashboardController;
use App\Http\Controllers\Cmf\DashboardController as CmfDashboardController;
use App\Http\Controllers\TatuaStaff\DashboardController as TatuaStaffDashboardController;
use App\Http\Controllers\BookstallsStaff\DashboardController as BookstallsStaffDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products public routes
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{source}', [ProductController::class, 'bySource'])->name('products.source');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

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

// ==================== RESET PASSWORD ====================
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// ==================== PASSWORD RESET CONFIRMATION ====================
Route::get('/password/reset-confirmation', function () {
    return view('auth.reset-confirmation');
})->name('password.reset.confirmation');

// ==================== TEST MAIL ROUTE (Remove after testing) ====================
Route::get('/test-mail', function () {
    try {
        Mail::raw('Test email from FOCUS Kenya!', function ($message) {
            $message->to('test@example.com')
                ->subject('Test Email from FOCUS Kenya');
        });
        return 'Email sent successfully! Check your Mailtrap inbox at https://mailtrap.io';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// ==================== TEST CSRF ROUTE (Remove after testing) ====================
Route::get('/test-csrf', function () {
    return '<form method="POST" action="/test-post">' . csrf_field() . '<button type="submit">Test</button></form>';
});

Route::post('/test-post', function () {
    return 'CSRF Working!';
});

// ==================== EMAIL VERIFICATION ROUTES ====================
Route::get('/email/verify', [VerificationController::class, 'show'])
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.resend');

Route::get('/email/verified', [VerificationController::class, 'success'])
    ->name('verification.success');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ==================== STUDENT DASHBOARD ====================
    Route::middleware('student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== ASSOCIATE DASHBOARD ====================
    Route::middleware('associate')->prefix('associate')->name('associate.')->group(function () {
        Route::get('/dashboard', [AssociateDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== STEM DASHBOARD ====================
    Route::middleware('stem')->prefix('stem')->name('stem.')->group(function () {
        Route::get('/dashboard', [StemDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== CMF DASHBOARD ====================
    Route::middleware('cmf')->prefix('cmf')->name('cmf.')->group(function () {
        Route::get('/dashboard', [CmfDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== TATUA STAFF DASHBOARD ====================
    Route::middleware('tatua_staff')->prefix('tatua')->name('tatua.')->group(function () {
        Route::get('/dashboard', [TatuaStaffDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== BOOKSTALLS STAFF DASHBOARD ====================
    Route::middleware('bookstalls_staff')->prefix('bookstalls')->name('bookstalls.')->group(function () {
        Route::get('/dashboard', [BookstallsStaffDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== ADMIN PANEL ====================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Product Management Routes
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/products/{product}/stock', [AdminProductController::class, 'stock'])->name('products.stock');
        Route::post('/products/{product}/stock', [AdminProductController::class, 'updateStock'])->name('products.update-stock');
    });
});

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return redirect('/');
});
