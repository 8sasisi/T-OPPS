@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
@php
    $patientProfileExists = Auth::user()->patientProfile()->exists();
@endphp

@push('styles')
<style>
    .patient-actions-panel {
        border-radius: 1.5rem;
    }

    .patient-actions-list {
        align-items: flex-start;
    }

    .patient-action-btn {
        min-width: min(100%, 18.5rem);
        justify-content: flex-start;
        padding-left: 1.45rem;
        padding-right: 1.45rem;
        text-align: left;
    }

    @media (max-width: 767.98px) {
        .patient-action-btn {
            width: 100%;
            min-width: 0;
            justify-content: center;
            text-align: center;
        }
    }
</style>
@endpush

<div class="container-fluid px-4 py-3">
    <div class="hero-panel p-4 mb-4">
        <h1 class="h4 h-md-3 mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
        <p class="mb-0">Your T-OPPS dashboard gives you quick access to appointments, medical records, and recent activity in a calm, trusted Tanzanian healthcare palette.</p>
    </div>

    @unless($patientProfileExists)
        <div class="alert alert-warning-custom alert-dismissible fade show" role="alert">
            <strong>Important:</strong> Your patient profile is incomplete. Please complete it to access all features.
            <a href="{{ route('patient.profile.create') }}" class="alert-link ms-2">Complete Profile Now</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endunless

    <!-- Stats Grid -->
    <div class="row g-3 g-md-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('patient.appointments.index') }}" class="text-decoration-none text-reset">
                <div class="stat-card p-3 h-100">
                    <h6 class="mb-2 stat-label small">Appointments</h6>
                    <h2 class="mb-0 h4 stat-value">0</h2>
                    <small class="text-muted">Upcoming</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('patient.medical-records.index') }}" class="text-decoration-none text-reset">
                <div class="stat-card highlight p-3 h-100">
                    <h6 class="mb-2 stat-label small">Medical Records</h6>
                    <h2 class="mb-0 h4 stat-value">3</h2>
                    <small class="text-muted">Available</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('notifications.index') }}" class="text-decoration-none text-reset">
                <div class="stat-card p-3 h-100">
                    <h6 class="mb-2 stat-label small">Notifications</h6>
                    <h2 class="mb-0 h4 stat-value">{{ $patientProfileExists ? 2 : 3 }}</h2>
                    <small class="text-muted">Unread</small>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('patient.profile.create') }}" class="text-decoration-none text-reset">
                <div class="stat-card highlight p-3 h-100">
                    <h6 class="mb-2 stat-label small">Pre-Regs</h6>
                    <h2 class="mb-0 h4 stat-value">1</h2>
                    <small class="text-muted">Active</small>
                </div>
            </a>
        </div>
    </div>

    <!-- Actions & Activity -->
    <div class="row mt-4">
        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <div class="card card-custom section-panel patient-actions-panel p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-bolt text-primary me-2"></i> Quick Actions
                </h5>
                <div class="d-grid gap-3 patient-actions-list">
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary btn-lg rounded-pill patient-action-btn">
                        <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                    </a>
                    @if(!$patientProfileExists)
                        <a href="{{ route('patient.profile.create') }}" class="btn btn-outline-primary btn-lg rounded-pill patient-action-btn">
                            <i class="fas fa-edit me-2"></i>Complete Profile
                        </a>
                    @else
                        <button class="btn btn-outline-primary btn-lg rounded-pill patient-action-btn" disabled>
                            <i class="fas fa-edit me-2"></i>Profile Complete
                        </button>
                    @endif
                    <a href="{{ route('patient.medical-records.index') }}" class="btn btn-outline-primary btn-lg rounded-pill patient-action-btn">
                        <i class="fas fa-file-medical me-2"></i>View Records
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card card-custom p-4 h-100 section-panel">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-history text-primary me-2"></i> Recent Activity
                </h5>
                <div class="list-group list-group-flush">
                    <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                        <div class="status-pill status-pill-success p-2 rounded-circle me-3">
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                        <div><small class="fw-bold d-block">Account Created</small><small class="text-muted">2 hours ago</small></div>
                    </div>
                    @if(!$patientProfileExists)
                        <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                            <div class="status-pill status-pill-warning p-2 rounded-circle me-3">
                                <i class="fas fa-clock text-primary"></i>
                            </div>
                            <div><small class="fw-bold d-block">Profile Pending</small><small class="text-muted">Complete your registration</small></div>
                        </div>
                    @else
                        <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                            <div class="status-pill status-pill-success p-2 rounded-circle me-3">
                                <i class="fas fa-check-circle text-primary"></i>
                            </div>
                            <div><small class="fw-bold d-block">Profile Completed</small><small class="text-muted">Registration details verified</small></div>
                        </div>
                    @endif
                    <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                        <div class="status-pill status-pill-info p-2 rounded-circle me-3">
                            <i class="fas fa-info-circle text-primary"></i>
                        </div>
                        <div><small class="fw-bold d-block">System Update</small><small class="text-muted">New features available</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-3 d-flex align-items-center">
                        <i class="fas fa-calendar-alt text-primary me-2"></i>Upcoming Appointments
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 table-custom">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th class="d-none d-md-table-cell">Doctor</th>
                                    <th class="d-none d-sm-table-cell">Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>No upcoming appointments</strong><br><small class="text-muted">Schedule one to get started</small></td>
                                    <td class="d-none d-md-table-cell">-</td>
                                    <td class="d-none d-sm-table-cell">-</td>
                                    <td><span class="badge badge-status">Empty</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('patient.appointments.index') }}" class="btn btn-link p-0">
                            View all appointments <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
