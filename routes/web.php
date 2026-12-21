<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::post('locale', LocaleController::class)->name('locale.update');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::inertia('dashboard/company-admin', 'dashboards/CompanyAdmin')
        ->middleware(EnsureUserHasRole::class.':company_admin')
        ->name('dashboard.company-admin');
    Route::inertia('dashboard/follow-up', 'dashboards/FollowUp')
        ->middleware(EnsureUserHasRole::class.':follow_up')
        ->name('dashboard.follow-up');
    Route::inertia('dashboard/technician', 'dashboards/Technician')
        ->middleware(EnsureUserHasRole::class.':technician')
        ->name('dashboard.technician');
});

require __DIR__.'/settings.php';
