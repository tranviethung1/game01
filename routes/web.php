<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\PayoneerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// --- Auth routes (guest only) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Main site (requires login with hung/hung) ---
Route::middleware('auth')->group(function () {
    Route::get('/', [DonationController::class, 'index'])->name('home');
    Route::post('/donation/create', [DonationController::class, 'create'])->name('donation.create');
    Route::post('/donation/capture', [DonationController::class, 'capture'])->name('donation.capture');
    Route::get('/transactions', [DonationController::class, 'history'])->name('transactions');

    Route::post('/payoneer/create', [PayoneerController::class, 'create'])->name('payoneer.create');
    Route::get('/payoneer/return', [PayoneerController::class, 'handleReturn'])->name('payoneer.return');
    Route::get('/payoneer/cancel', [PayoneerController::class, 'cancel'])->name('payoneer.cancel');

    Route::view('/terms', 'terms')->name('terms');
    Route::view('/refund-policy', 'refund-policy')->name('refund-policy');

    Route::get('/profile/{uid}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/{uid}/success', [ProfileController::class, 'success'])->name('profile.success');
});

// --- Webhooks (no auth, CSRF excluded in bootstrap/app.php) ---
Route::post('/payoneer/webhook', [PayoneerController::class, 'webhook'])->name('payoneer.webhook');
Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle'])->name('paypal.webhook');

// --- Admin panel (login: admin/admin) ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);

    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::patch('/transaction/{donation}', [AdminController::class, 'updateStatus'])->name('admin.transaction.update');
        Route::delete('/transaction/{donation}', [AdminController::class, 'destroy'])->name('admin.transaction.delete');
    });
});
