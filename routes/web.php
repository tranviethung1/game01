<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\PayoneerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home / Donate form
Route::get('/', [DonationController::class, 'index'])->name('home');

// PayPal Donation API routes
Route::post('/donation/create', [DonationController::class, 'create'])->name('donation.create');
Route::post('/donation/capture', [DonationController::class, 'capture'])->name('donation.capture');
Route::get('/transactions', [DonationController::class, 'history'])->name('transactions');

// Payoneer Donation routes
Route::post('/payoneer/create', [PayoneerController::class, 'create'])->name('payoneer.create');
Route::get('/payoneer/return', [PayoneerController::class, 'handleReturn'])->name('payoneer.return');
Route::get('/payoneer/cancel', [PayoneerController::class, 'cancel'])->name('payoneer.cancel');
Route::post('/payoneer/webhook', [PayoneerController::class, 'webhook'])->name('payoneer.webhook');

// Legal pages
Route::view('/terms', 'terms')->name('terms');
Route::view('/refund-policy', 'refund-policy')->name('refund-policy');

// Profile routes
Route::get('/profile/{uid}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/{uid}/success', [ProfileController::class, 'success'])->name('profile.success');

// PayPal webhook (excluded from CSRF in bootstrap/app.php)
Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle'])->name('paypal.webhook');
