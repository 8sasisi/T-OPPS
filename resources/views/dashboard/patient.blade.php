@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">
    <h1 class="h4 h-md-3 mb-4">Welcome back, {{ Auth::user()->name }}!</h1>
    
    <!-- Stats Grid - Responsive -->
    <div class="row g-3 g-md-4">
        <div class="col-6 col-md-3">
            <div class="stat-card bg-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Appointments</h6>
                <h2 class="mb-0 h4">0</h2>
                <small class="text-muted">Upcoming</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-primary text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Medical Records</h6>
                <h2 class="mb-0 h4">3</h2>
                <small class="text-white-50">Available</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-warning text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Notifications</h6>
                <h2 class="mb-0 h4">2</h2>
                <small class="text-white-50">Unread</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-secondary text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Pre-Regs</h6>
                <h2 class="mb-0 h4">1</h2>
                <small class="text-white-50">Active</small>
            </div>
        </div>
    </div>

    <!-- Actions & Activity -->
    <div class="row mt-4">
        <!-- Quick Actions -->
        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-bolt text-primary me-2"></i>
                    Quick Actions
                </h5>
                <div class="d-grid gap-2 d-md-block">
                    <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary btn-lg rounded-pill w-100 w-md-auto mb-2 mb-md-0 me-md-2">
                         <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                     </a>
                    <button class="btn btn-outline-primary rounded-pill w-100 w-md-auto mb-2 mb-md-0 me-md-2">
                        <i class="fas fa-edit me-2"></i>Pre-Registration
                    </button>
                    <button class="btn btn-outline-primary rounded-pill w-100 w-md-auto">
                        <i class="fas fa-file-medical me-2"></i>View Records
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-12 col-lg-6">
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-history text-muted me-2"></i>
                    Recent Activity
                </h5>
                <div class="list-group list-group-flush">
                    <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div>
                            <small class="fw-bold d-block">Account Created</small>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                    </div>
                    <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        <div>
                            <small class="fw-bold d-block">Profile Pending</small>
                            <small class="text-muted">Complete your registration</small>
                        </div>
                    </div>
                    <div class="list-group-item bg-transparent border-0 px-0 py-2 d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="fas fa-info-circle text-info"></i>
                        </div>
                        <div>
                            <small class="fw-bold d-block">System Update</small>
                            <small class="text-muted">New features available</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Appointments Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom bg-white">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-3 d-flex align-items-center">
                        <i class="fas fa-calendar-alt text-primary me-2"></i>
                        Upcoming Appointments
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th class="d-none d-md-table-cell">Doctor</th>
                                    <th class="d-none d-sm-table-cell">Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>No upcoming appointments</strong>
                                        <br><small class="text-muted">Schedule one to get started</small>
                                    </td>
                                    <td class="d-none d-md-table-cell">-</td>
                                    <td class="d-none d-sm-table-cell">-</td>
                                    <td><span class="badge bg-light text-muted border">Empty</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-link text-primary p-0">
                            View all appointments <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection