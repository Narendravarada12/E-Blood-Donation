<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\BloodVaultController;

// ── Public Routes ────────────────────────────────────────────
Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing');

// Auth
Route::get('/login',            [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',           [AuthController::class, 'login'])->name('login.post');
Route::get('/register',         [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',        [AuthController::class, 'register'])->name('register.post');
Route::post('/logout',          [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password',  [AuthController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password',  [AuthController::class, 'resetPassword'])->name('password.update');

// ── User Routes (authenticated) ──────────────────────────────
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard',            [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile',              [UserController::class, 'profile'])->name('profile');
    Route::put('/profile',              [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/donors',               [UserController::class, 'nearbyDonors'])->name('donors');

    // Blood Requests
    Route::get('/requests',             [BloodRequestController::class, 'index'])->name('requests');
    Route::get('/requests/create',      [BloodRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests',            [BloodRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{id}',        [BloodRequestController::class, 'show'])->name('requests.show');

    // Donations
    Route::get('/donations',            [DonationController::class, 'userHistory'])->name('donations');
    Route::post('/donate/{requestId}',  [DonationController::class, 'donate'])->name('donate');

    // Badges
    Route::get('/badges',               [UserController::class, 'badges'])->name('badges');

    // Revenue Features
    Route::get('/premium',              [SubscriptionController::class, 'showPremium'])->name('premium');
    Route::post('/premium/subscribe',   [SubscriptionController::class, 'subscribe'])->name('premium.subscribe');

    // Blood Vault (Phase 3)
    Route::get('/vault',             [BloodVaultController::class, 'index'])->name('vault');
    Route::post('/vault/donate',      [BloodVaultController::class, 'donateToBank'])->name('vault.donate');
    Route::post('/vault/redeem',      [BloodVaultController::class, 'redeemFromVault'])->name('vault.redeem');

    Route::get('/requests/{id}/boost',  [SubscriptionController::class, 'boostRequest'])->name('requests.boost');
    Route::post('/requests/{id}/boost', [SubscriptionController::class, 'processBoost'])->name('requests.processBoost');
});

// ── Admin Routes ─────────────────────────────────────────────
Route::get('/admin/login',   [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login',  [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                [AdminController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users',                    [AdminController::class, 'users'])->name('users');
    Route::get('/users/{id}/edit',          [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}',               [AdminController::class, 'updateUser'])->name('users.update');
    Route::put('/users/{id}/toggle',        [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::put('/users/{id}/verify',        [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::delete('/users/{id}',            [AdminController::class, 'deleteUser'])->name('users.delete');

    // Blood Requests
    Route::get('/requests',                 [AdminController::class, 'requests'])->name('requests');
    Route::put('/requests/{id}/approve',    [AdminController::class, 'approveRequest'])->name('requests.approve');
    Route::put('/requests/{id}/reject',     [AdminController::class, 'rejectRequest'])->name('requests.reject');

    // Donations
    Route::get('/donations',                [AdminController::class, 'donations'])->name('donations');

    // Search API
    Route::get('/search/donors',            [AdminController::class, 'searchDonors'])->name('search.donors');
});

// ── API Routes (for future mobile app) ──────────────────────
Route::prefix('api/v1')->name('api.')->group(function () {
    Route::post('/login',       [AuthController::class, 'apiLogin'])->name('login');
    Route::get('/donors',       [UserController::class, 'apiDonors'])->name('donors');
    Route::get('/requests',     [BloodRequestController::class, 'apiRequests'])->name('requests');
});
