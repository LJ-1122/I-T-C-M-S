<?php

use App\Http\Controllers\Platform\CompanyAdminPasswordController;
use App\Http\Controllers\Platform\DashboardController;
use App\Http\Controllers\Platform\InvitationController;
use App\Http\Controllers\Platform\SessionController;
use App\Http\Controllers\Platform\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')->name('platform.')->group(function () {
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store'])->middleware('throttle:platform')->name('login.store');
    Route::get('two-factor', [TwoFactorController::class, 'create'])->name('two-factor');
    Route::post('two-factor', [TwoFactorController::class, 'store'])->middleware('throttle:platform')->name('two-factor.store');

    // auth.session signs an owner out everywhere when the password changes.
    Route::middleware(['auth:platform', 'auth.session'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('invitations', [InvitationController::class, 'store'])->name('invitations.store');
        Route::delete('invitations/{invitation}', [InvitationController::class, 'destroy'])->name('invitations.destroy');
        // Counted per owner, from any address. The `platform` limit counts a signed-in owner by address only.
        Route::post('companies/{tenant}/admin-password', CompanyAdminPasswordController::class)
            ->middleware('throttle:5,1,owner-code:')
            ->name('companies.admin-password');
        Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
    });
});
