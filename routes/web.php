<?php

use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::post('locale', LocaleController::class)->name('locale.update');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::inertia('dashboard/company-admin', 'dashboards/CompanyAdmin')->name('dashboard.company-admin');
    Route::inertia('dashboard/follow-up', 'dashboards/FollowUp')->name('dashboard.follow-up');
    Route::inertia('dashboard/technician', 'dashboards/Technician')->name('dashboard.technician');
});

Route::prefix('demo')->name('demo.')->group(function () {
    Route::redirect('/', '/demo/company-admin')->name('index');
    Route::inertia('company-admin', 'dashboards/CompanyAdmin', ['demoMode' => true])->name('company-admin');
    Route::inertia('follow-up', 'dashboards/FollowUp', ['demoMode' => true])->name('follow-up');
    Route::inertia('technician', 'dashboards/Technician', ['demoMode' => true])->name('technician');
});

require __DIR__.'/settings.php';
