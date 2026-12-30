<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\SettingsController;

Route::redirect('/', '/dashboard');

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')->name('login.submit');

    Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:10,1')->name('two-factor.verify');
    Route::post('/two-factor/resend', [TwoFactorController::class, 'resend'])
        ->middleware('throttle:3,1')->name('two-factor.resend');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Forgot / reset password (route names Laravel ke liye fixed hain)
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logged in, email verified ho ya na ho
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/keep-alive', fn () => response()->noContent())->name('keep-alive');

    Route::get('/email/verify', [AuthController::class, 'verifyNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')->name('verification.send');
});

// Logged in AND verified
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/products/bulk', [ProductController::class, 'bulk'])->name('products.bulk');
    Route::resource('products', ProductController::class);

    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Trash
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::delete('/trash', [TrashController::class, 'empty'])->name('trash.empty');
    Route::patch('/trash/{product}/restore', [TrashController::class, 'restore'])
        ->withTrashed()->name('trash.restore');
    Route::delete('/trash/{product}', [TrashController::class, 'forceDelete'])
        ->withTrashed()->name('trash.force-delete');

    Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
    // Profile
    Route::put('/profile/two-factor', [ProfileController::class, 'updateTwoFactor'])->name('profile.two-factor');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');

    Route::get('/products/{product}/labels', [ProductController::class, 'labels'])->name('products.labels');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    // Sirf administrators
    Route::middleware('can:manage-users')->prefix('admin')->group(function () {
    // Route::resource('users', UserController::class)->except(['create', 'store']);
});

Route::middleware('can:manage-users')->prefix('admin')->group(function () {
    Route::resource('users', UserController::class);
    Route::get('/products/{id}', [ProductController::class, 'adminShow'])
        ->whereNumber('id')->name('admin.products.show');
});

});