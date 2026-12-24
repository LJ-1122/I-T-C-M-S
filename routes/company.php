<?php

use App\Enums\CompanyRole;
use App\Http\Controllers\Company\JobTypeController;
use App\Http\Controllers\Company\StaffController;
use App\Http\Controllers\Company\TeamController;
use App\Http\Controllers\Company\WorkOrderActionController;
use App\Http\Controllers\Company\WorkOrderController;
use App\Http\Controllers\Company\WorkOrderPhotoController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware(EnsureUserHasRole::class.':'.CompanyRole::CompanyAdmin->value)->group(function () {
        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
        Route::post('staff/{staff}/password', [StaffController::class, 'resetPassword'])->name('staff.reset-password');

        Route::resource('teams', TeamController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('job-types', JobTypeController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // WorkOrderPolicy decides who sees and does what.
    Route::resource('work-orders', WorkOrderController::class)->except('destroy');

    Route::prefix('work-orders/{work_order}')->name('work-orders.')->controller(WorkOrderActionController::class)->group(function () {
        Route::post('assign', 'assign')->name('assign');
        Route::post('team', 'changeTeam')->name('change-team');
        Route::post('start', 'start')->name('start');
        Route::post('submit', 'submit')->name('submit');
        Route::post('approve', 'approve')->name('approve');
        Route::post('return', 'return')->name('return');
        Route::post('cancel', 'cancel')->name('cancel');
    });

    Route::post('work-orders/{work_order}/photos', [WorkOrderPhotoController::class, 'store'])->name('work-orders.photos.store');
    Route::get('photos/{photo}', [WorkOrderPhotoController::class, 'show'])->name('photos.show');
    Route::delete('photos/{photo}', [WorkOrderPhotoController::class, 'destroy'])->name('photos.destroy');
});
