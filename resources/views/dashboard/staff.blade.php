@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')
<div class="container-fluid px-4 py-3">
    <h1 class="h4 h-md-3 mb-4">Staff Dashboard</h1>
    
    <div class="row g-3 g-md-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Today's Appointments</h6>
                <h2 class="mb-0 h3">12</h2>
                <small class="text-muted">Next in 2h</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-primary text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Pending Pre-Regs</h6>
                <h2 class="mb-0 h3">8</h2>
                <small class="text-white-50">Awaiting review</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-success text-white p-3 h-100">
                <h6 class="mb-2 opacity-75 small">Available Slots</h6>
                <h2 class="mb-0 h3">24</h2>
                <small class="text-white-50">Today</small>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom bg-white">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-3 d-flex align-items-center">
                        <i class="fas fa-calendar-day text-primary me-2"></i>
                        Today's Schedule
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th class="d-none d-md-table-cell">Patient</th>
                                    <th class="d-none d-sm-table-cell">Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>09:00 AM</strong></td>
                                    <td class="d-none d-md-table-cell">John Mushi</td>
                                    <td class="d-none d-sm-table-cell">Checkup</td>
                                    <td><span class="badge bg-success rounded-pill">Confirmed</span></td>
                                </tr>
                                <tr>
                                    <td><strong>10:30 AM</strong></td>
                                    <td class="d-none d-md-table-cell">Sarah Ndalu</td>
                                    <td class="d-none d-sm-table-cell">Vaccination</td>
                                    <td><span class="badge bg-warning rounded-pill">Pending</span></td>
                                </tr>
                                <tr>
                                    <td><strong>02:00 PM</strong></td>
                                    <td class="d-none d-md-table-cell">Peter Omary</td>
                                    <td class="d-none d-sm-table-cell">Follow-up</td>
                                    <td><span class="badge bg-info rounded-pill">Scheduled</span></td>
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