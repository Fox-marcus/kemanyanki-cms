<?php

use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\LogoutController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'show'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::get('2fa/challenge', [TwoFactorChallengeController::class, 'show'])->name('2fa.challenge');
        Route::post('2fa/challenge', [TwoFactorChallengeController::class, 'verify'])->name('2fa.verify');
        Route::get('2fa/recovery', [TwoFactorChallengeController::class, 'recoveryForm'])->name('2fa.recovery');
        Route::post('2fa/recovery', [TwoFactorChallengeController::class, 'verifyRecovery'])->name('2fa.recovery.verify');

        Route::get('forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
        Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
        Route::get('reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
        Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
    });

    Route::middleware(['auth', 'active'])->group(function () {
        Route::post('logout', LogoutController::class)->name('logout');
        Route::get('/', fn () => view('admin.dashboard.index'))->name('dashboard');

        // Profile
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // 2FA management
        Route::get('profile/2fa', [TwoFactorController::class, 'index'])->name('2fa.index');
        Route::post('profile/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
        Route::post('profile/2fa/confirm', [TwoFactorController::class, 'confirm'])->name('2fa.confirm');
        Route::get('profile/2fa/recovery', [TwoFactorController::class, 'showRecoveryCodes'])->name('2fa.recovery.show');
        Route::post('profile/2fa/recovery/regenerate', [TwoFactorController::class, 'regenerateRecovery'])->name('2fa.recovery.regenerate');
        Route::delete('profile/2fa', [TwoFactorController::class, 'disable'])->name('2fa.disable');

        // Pages CRUD
        Route::resource('pages', PageController::class)->except(['show']);
    });
});