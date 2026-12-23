<?php

use App\Enums\CompanyRole;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('locale', LocaleController::class)->name('locale.update');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::inertia('dashboard/company-admin', 'dashboards/CompanyAdmin')
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::CompanyAdmin->value)
        ->name('dashboard.company-admin');
    Route::inertia('dashboard/follow-up', 'dashboards/FollowUp')
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::FollowUp->value)
        ->name('dashboard.follow-up');
    Route::inertia('dashboard/technician', 'dashboards/Technician')
        ->middleware(EnsureUserHasRole::class.':'.CompanyRole::Technician->value)
        ->name('dashboard.technician');
});

require __DIR__.'/settings.php';
