@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">
    <h1 class="h4 h-md-3 mb-4">Admin Dashboard</h1>
    
    <div class="row g-3 g-md-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Total Users</h6>
                <h2 class="mb-0 h2">{{ $stats['total_users'] ?? 0 }}</h2>
                <small class="text-muted">All roles</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-info text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Patients</h6>
                <h2 class="mb-0 h2">{{ $stats['total_patients'] ?? 0 }}</h2>
                <small class="text-white-50">Registered</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-success text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Receptionists</h6>
                <h2 class="mb-0 h2">{{ $stats['total_receptionists'] ?? 0 }}</h2>
                <small class="text-white-50">Active</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-warning text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Facilities</h6>
                <h2 class="mb-0 h2">{{ $stats['total_facilities'] ?? 50 }}</h2>
                <small class="text-white-50">Partnered</small>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom bg-white">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-3 d-flex align-items-center">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        System Overview
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Metric</th>
                                    <th class="d-none d-sm-table-cell">Today</th>
                                    <th class="d-none d-md-table-cell">This Week</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>New Registrations</strong></td>
                                    <td class="d-none d-sm-table-cell">45</td>
                                    <td class="d-none d-md-table-cell">312</td>
                                    <td><span class="badge bg-success rounded-pill">+12%</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Pre-Registrations</strong></td>
                                    <td class="d-none d-sm-table-cell">78</td>
                                    <td class="d-none d-md-table-cell">524</td>
                                    <td><span class="badge bg-info rounded-pill">Active</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Completed Appointments</strong></td>
                                    <td class="d-none d-sm-table-cell">156</td>
                                    <td class="d-none d-md-table-cell">892</td>
                                    <td><span class="badge bg-success rounded-pill">On Track</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
