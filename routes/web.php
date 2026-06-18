<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientMedicalRecordController;
use App\Http\Controllers\VaccinationHistoryController;
use App\Http\Controllers\HealthEducationController;
use App\Http\Controllers\Patient\PatientProfileController;
use App\Http\Controllers\Patient\RecordController;
use Illuminate\Support\Facades\Route;

// â”€â”€ Public routes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// â”€â”€ Authenticated routes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

Route::middleware('auth')->group(function () {

    // â”€â”€ Profile â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::get('/profile',                        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile',                      [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile',                     [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/notifications',                  [NotificationController::class, 'index'])
        ->name('notifications.index');

    // â”€â”€ Role-based dashboards â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::get('/patient/dashboard',   [DashboardController::class, 'patient'])
        ->middleware('role:patient')
        ->name('patient.dashboard');

    Route::get('/receptionist/dashboard', [DashboardController::class, 'receptionist'])
        ->middleware('role:receptionist,staff')
        ->name('receptionist.dashboard');

    Route::prefix('receptionist')
        ->middleware('role:receptionist,staff')
        ->name('receptionist.')
        ->group(function () {
            Route::get('/appointments', [DashboardController::class, 'receptionistAppointments'])
                ->name('appointments');
            Route::get('/queue', [DashboardController::class, 'receptionistQueue'])
                ->name('queue');
            Route::get('/pre-registrations', [DashboardController::class, 'receptionistPreRegistrations'])
                ->name('pre-registrations');
            Route::get('/reports', [DashboardController::class, 'receptionistReports'])
                ->name('reports');
            Route::get('/settings', [DashboardController::class, 'receptionistSettings'])
                ->name('settings');
        });

    // Legacy path support for older links, no named route needed.
    Route::redirect('/staff/dashboard', '/receptionist/dashboard', 301)
        ->middleware('auth');

    Route::get('/admin/dashboard',     [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::prefix('receptionist/health-education')
        ->middleware('role:receptionist,staff')
        ->name('receptionist.health-education.')
        ->group(function () {
            Route::get('/', [HealthEducationController::class, 'manage'])
                ->name('index');
            Route::post('/', [HealthEducationController::class, 'store'])
                ->name('store');
            Route::get('/{healthEducationContent}/edit', [HealthEducationController::class, 'edit'])
                ->name('edit');
            Route::put('/{healthEducationContent}', [HealthEducationController::class, 'update'])
                ->name('update');
            Route::delete('/{healthEducationContent}', [HealthEducationController::class, 'destroy'])
                ->name('destroy');
        });

    // â”€â”€ Patient appointment routes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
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

    // â”€â”€ Facilities search API (used by booking form) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::prefix('api/facilities')
        ->middleware('auth')
        ->group(function () {
            Route::get('/search',   [App\Http\Controllers\FacilityController::class, 'search'])
                ->name('facilities.search');
            Route::get('/regions',  [App\Http\Controllers\FacilityController::class, 'regions'])
                ->name('facilities.regions');
        });

    // â”€â”€ Patient Profile (Pre-Registration) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::prefix('patient/profile')
        ->middleware('role:patient')
        ->group(function () {
            Route::get('/create',  [PatientProfileController::class, 'create'])
                ->name('patient.profile.create');
            Route::post('/',       [PatientProfileController::class, 'store'])
                ->name('patient.profile.store');
        });
    // â”€â”€ Patient Records Overview â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::get('patient/records', [RecordController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.records.index');
    // â”€â”€ Medical Records â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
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

    // â”€â”€ Vaccination History â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::get('patient/vaccinations',                       [VaccinationHistoryController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.vaccinations.index');

    Route::get('patient/vaccinations/{vaccination}',         [VaccinationHistoryController::class, 'show'])
        ->middleware('role:patient')
        ->name('patient.vaccinations.show');

    // â”€â”€ Health Education â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    Route::get('patient/health-education',  [HealthEducationController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.education.index');
});

// â”€â”€ Default /dashboard redirect â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if (! $user) {
        return redirect()->route('login');
    }
    
    return match ($user->role ?? 'patient') {
        'admin' => redirect()->route('admin.dashboard'),
        'receptionist', 'staff' => redirect()->route('receptionist.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default => redirect()->route('landing'),
    };
})->middleware(['auth'])->name('dashboard');

// â”€â”€ Auth routes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
require __DIR__.'/auth.php';
