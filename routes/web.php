<?php

use App\Enums\CompanyRole;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Company\RoleDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('locale', LocaleController::class)->name('locale.update');

Route::middleware('throttle:google')->group(function () {
    Route::get('auth/google', [GoogleController::class, 'redirect'])->middleware('guest')->name('google.redirect');
    Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('dashboard/company-admin', [RoleDashboardController::class, 'companyAdmin'])
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::CompanyAdmin->value)
        ->name('dashboard.company-admin');
    Route::get('dashboard/follow-up', [RoleDashboardController::class, 'followUp'])
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::FollowUp->value)
        ->name('dashboard.follow-up');
    Route::get('dashboard/technician', [RoleDashboardController::class, 'technician'])
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::Technician->value)
        ->name('dashboard.technician');
});

require __DIR__.'/company.php';
require __DIR__.'/settings.php';
require __DIR__.'/platform.php';
