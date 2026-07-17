<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClassAttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('can:manage-gym')->group(function () {
        Route::resource('plans', PlanController::class)->except(['show']);
        Route::resource('classes', GymClassController::class)->except(['show']);
    });

    Route::middleware('can:manage-memberships')->group(function () {
        Route::resource('members', MemberController::class);
        Route::resource('memberships', MembershipController::class)->except(['show']);
        Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'destroy']);
    });

    Route::middleware('can:manage-attendance')->group(function () {
        Route::get('classes/{class}', [GymClassController::class, 'show'])->name('classes.show');
        Route::get('attendance', [ClassAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('classes/{class}/attendance', [ClassAttendanceController::class, 'store'])->name('attendance.store');
        Route::delete('attendance/{attendance}', [ClassAttendanceController::class, 'destroy'])->name('attendance.destroy');
    });

    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->middleware('can:manage-users')->name('activity.index');
});
