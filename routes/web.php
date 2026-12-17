<?php

use App\Http\Controllers\Admin\DepositVerificationController;
use App\Http\Controllers\Admin\RedemptionController as AdminRedemptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\RewardItemController;
use App\Http\Controllers\WasteCategoryController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Daftar harga sampah (warga: read-only, admin: tabel kelola)
    Route::get('/waste-categories', [WasteCategoryController::class, 'index'])->name('waste-categories.index');

    // Setoran sampah
    Route::resource('deposits', DepositController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // Katalog & penukaran poin (warga)
    Route::get('/catalog', [RewardItemController::class, 'catalog'])->name('catalog');
    Route::get('/redemptions', [RedemptionController::class, 'index'])->name('redemptions.index');
    Route::post('/redemptions', [RedemptionController::class, 'store'])->name('redemptions.store');

    // ---------------- Admin ----------------
    Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
        Route::resource('waste-categories', WasteCategoryController::class)
            ->except(['index', 'show'])->parameters(['waste-categories' => 'wasteCategory']);
        Route::resource('reward-items', RewardItemController::class)
            ->except(['show'])->parameters(['reward-items' => 'rewardItem']);

        Route::post('/deposits/{deposit}/verify', [DepositVerificationController::class, 'verify'])->name('deposits.verify');
        Route::post('/deposits/{deposit}/reject', [DepositVerificationController::class, 'reject'])->name('deposits.reject');

        Route::get('/redemptions', [AdminRedemptionController::class, 'index'])->name('redemptions.index');
        Route::post('/redemptions/{redemption}/complete', [AdminRedemptionController::class, 'complete'])->name('redemptions.complete');
        Route::post('/redemptions/{redemption}/cancel', [AdminRedemptionController::class, 'cancel'])->name('redemptions.cancel');
    });
});
