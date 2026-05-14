<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Landing page route
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Default dashboard - redirects to role-based dashboard
Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default => redirect()->route('patient.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Role-based dashboards
    Route::get('/patient/dashboard', [DashboardController::class, 'patient'])
        ->middleware('role:patient')
        ->name('patient.dashboard');

    // Patient appointment routes
    Route::prefix('patient/appointments')->middleware('role:patient')->group(function () {
        Route::get('/', [App\Http\Controllers\Patient\AppointmentController::class, 'index'])
            ->name('patient.appointments.index');
        Route::get('/create', [App\Http\Controllers\Patient\AppointmentController::class, 'create'])
            ->name('patient.appointments.create');
        Route::post('/', [App\Http\Controllers\Patient\AppointmentController::class, 'store'])
            ->name('patient.appointments.store');
        Route::delete('/{appointment}', [App\Http\Controllers\Patient\AppointmentController::class, 'destroy'])
            ->name('patient.appointments.destroy');
    });

    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
});

// Auth routes
require __DIR__.'/auth.php';