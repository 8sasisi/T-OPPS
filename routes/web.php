<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientMedicalRecordController;
use App\Http\Controllers\VaccinationHistoryController;
use App\Http\Controllers\HealthEducationController;
use App\Http\Controllers\Patient\PatientProfileController;
use Illuminate\Support\Facades\Route;

// ── Public routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// ── Authenticated routes ─────────────────────────────────────────────────────

Route::middleware('auth')->group(function () {

    // ── Profile ──────────────────────────────────────────────────────────────
    Route::get('/profile',                        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile',                      [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile',                     [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/notifications',                  [NotificationController::class, 'index'])
        ->name('notifications.index');

    // ── Role-based dashboards ────────────────────────────────────────────────
    Route::get('/patient/dashboard',   [DashboardController::class, 'patient'])
        ->middleware('role:patient')
        ->name('patient.dashboard');

    Route::get('/staff/dashboard',     [DashboardController::class, 'staff'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    Route::get('/staff/patients',      [DashboardController::class, 'staffPatients'])
        ->middleware('role:staff')
        ->name('staff.patients.index');

    Route::get('/admin/dashboard',     [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    // ── Patient appointment routes ───────────────────────────────────────────
    Route::prefix('patient/appointments')
        ->middleware('role:patient')
        ->group(function () {
            Route::get('/',        [App\Http\Controllers\Patient\AppointmentController::class, 'index'])
                ->name('patient.appointments.index');
            Route::get('/create',  [App\Http\Controllers\Patient\AppointmentController::class, 'create'])
                ->name('patient.appointments.create');
            Route::post('/',       [App\Http\Controllers\Patient\AppointmentController::class, 'store'])
                ->name('patient.appointments.store');
            Route::delete('/{appointment}',
                [App\Http\Controllers\Patient\AppointmentController::class, 'destroy'])
                ->name('patient.appointments.destroy');
        });

    // ── Facilities search API (used by booking form) ───────────────────────
    Route::prefix('api/facilities')
        ->middleware('auth')
        ->group(function () {
            Route::get('/search',   [App\Http\Controllers\FacilityController::class, 'search'])
                ->name('facilities.search');
            Route::get('/regions',  [App\Http\Controllers\FacilityController::class, 'regions'])
                ->name('facilities.regions');
        });

    // ── Patient Profile (Pre-Registration) ───────────────────────────────────
    Route::prefix('patient/profile')
        ->middleware('role:patient')
        ->group(function () {
            Route::get('/create',  [PatientProfileController::class, 'create'])
                ->name('patient.profile.create');
            Route::post('/',       [PatientProfileController::class, 'store'])
                ->name('patient.profile.store');
        });

    // ── Medical Records ──────────────────────────────────────────────────────
    Route::get('patient/medical-records',                   [PatientMedicalRecordController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.medical-records.index');

    Route::get('patient/lab-results',                      [PatientMedicalRecordController::class, 'labResults'])
        ->middleware('role:patient')
        ->name('patient.lab-results');

    Route::get('patient/prescriptions',                    [PatientMedicalRecordController::class, 'prescriptions'])
        ->middleware('role:patient')
        ->name('patient.prescriptions');

    Route::get('patient/medical-records/{medicalRecord}',   [PatientMedicalRecordController::class, 'show'])
        ->middleware('role:patient')
        ->name('patient.medical-records.show');

    // ── Vaccination History ──────────────────────────────────────────────────
    Route::get('patient/vaccinations',                       [VaccinationHistoryController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.vaccinations.index');

    Route::get('patient/vaccinations/{vaccination}',         [VaccinationHistoryController::class, 'show'])
        ->middleware('role:patient')
        ->name('patient.vaccinations.show');

    // ── Health Education ─────────────────────────────────────────────────────
    Route::get('patient/health-education',  [HealthEducationController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.education.index');
});

// ── Default /dashboard redirect (authenticated + verified) ───────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user?->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'staff'   => redirect()->route('staff.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default   => redirect()->route('patient.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// ── Auth routes ──────────────────────────────────────────────────────────────
require __DIR__.'/auth.php';
