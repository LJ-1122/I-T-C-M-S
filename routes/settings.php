<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\Settings\TemporaryPasswordController;
/* @chisel-password-confirmation */
use Illuminate\Auth\Middleware\RequirePassword;
/* @end-chisel-password-confirmation */
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('temporary-password', [TemporaryPasswordController::class, 'edit'])->name('temporary-password.edit');
    Route::put('temporary-password', [TemporaryPasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('temporary-password.update');

    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('settings/security', [SecurityController::class, 'edit'])
        /* @chisel-password-confirmation */
        ->middleware(RequirePassword::class)
        /* @end-chisel-password-confirmation */
        ->name('security.edit');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    // As with a passkey, a new way to sign in needs the password first.
    Route::middleware(RequirePassword::class)->group(function () {
        Route::post('settings/google', [GoogleController::class, 'connect'])->middleware('throttle:google')->name('google.connect');
        Route::delete('settings/google', [GoogleController::class, 'disconnect'])->name('google.disconnect');
    });

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
});

/* @chisel-passkeys */
Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
/* @end-chisel-passkeys */
