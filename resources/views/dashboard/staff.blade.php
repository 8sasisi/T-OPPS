@extends('layouts.app')

@section('title', 'Staff Dashboard')

@push('styles')
<style>
    :root {
        --topps-primary: #016a4e;
        --topps-dark: #015c46;
        --topps-darker: #023e30;
        --topps-page: #eef4f0;
        --topps-card: #ffffff;
        --topps-text: #1a2e28;
        --topps-muted: #6c8b7c;
        --topps-border: #dde9e3;
        --topps-success: #28a745;
        --topps-warning: #ffc107;
        --topps-danger: #d9534f;
        --topps-info: #17a2b8;
    }

    .staff-dashboard {
        color: var(--topps-text);
    }

    .staff-card {
        background: var(--topps-card);
        border: 1px solid var(--topps-border);
        border-radius: 1rem;
        box-shadow: 0 4px 18px rgba(1, 106, 78, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .staff-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(1, 106, 78, 0.1);
    }

    .staff-header {
        background: linear-gradient(135deg, var(--topps-dark), var(--topps-darker));
        color: #ffffff;
        border-radius: 1rem;
        padding: 1.25rem;
    }

    .staff-header .text-muted-light {
        color: rgba(255, 255, 255, 0.76);
    }

    .staff-toolbar .form-control,
    .staff-toolbar .form-select {
        border-color: var(--topps-border);
        border-radius: 0.85rem;
    }

    .staff-stat {
        min-height: 138px;
        padding: 1rem;
    }

    .staff-stat-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 0.9rem;
        background: #c8f0e3;
        color: var(--topps-primary);
        font-size: 1.25rem;
    }

    .staff-stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--topps-text);
        line-height: 1;
    }

    .staff-muted {
        color: var(--topps-muted);
    }

    .staff-section-title {
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 0;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.35rem 0.65rem;
        font-weight: 700;
        font-size: 0.76rem;
        white-space: nowrap;
    }

    .status-confirmed { background: #c8f0e3; color: #016a4e; }
    .status-waiting { background: #fff3cd; color: #856404; }
    .status-progress { background: #cce5ff; color: #004085; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .status-review { background: #fff3cd; color: #856404; }
    .status-docs { background: #f8d7da; color: #721c24; }

    .btn-topps {
        --bs-btn-bg: #016a4e;
        --bs-btn-border-color: #016a4e;
        --bs-btn-color: #ffffff;
        --bs-btn-hover-bg: #015c46;
        --bs-btn-hover-border-color: #015c46;
        --bs-btn-hover-color: #ffffff;
        border-radius: 999px;
        font-weight: 700;
    }

    .btn-soft {
        border: 1px solid var(--topps-border);
        background: #f8fbf9;
        color: var(--topps-text);
        border-radius: 999px;
        font-weight: 700;
    }

    .btn-soft:hover {
        border-color: var(--topps-primary);
        color: var(--topps-primary);
        background: #eef9f4;
    }

    .quick-action {
        border: 1px solid var(--topps-border);
        background: #ffffff;
        color: var(--topps-text);
        border-radius: 1rem;
        padding: 0.9rem;
        text-align: left;
        width: 100%;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .quick-action:hover {
        transform: translateY(-2px);
        border-color: var(--topps-primary);
    }

    .quick-action i {
        width: 38px;
        height: 38px;
        display: inline-grid;
        place-items: center;
        border-radius: 0.8rem;
        margin-right: 0.65rem;
        color: #ffffff;
    }

    .activity-dot {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #eef4f0;
        color: var(--topps-primary);
        flex: 0 0 38px;
    }

    .capacity-bar {
        height: 0.7rem;
        border-radius: 999px;
        background: #e6f2ed;
        overflow: hidden;
    }

    .capacity-bar span {
        display: block;
        width: 75%;
        height: 100%;
        background: var(--topps-primary);
    }

    @media (max-width: 767.98px) {
        .appointments-table thead,
        .queue-table thead {
            display: none;
        }

        .appointments-table tr,
        .queue-table tr {
            display: block;
            border: 1px solid var(--topps-border);
            border-radius: 1rem;
            margin-bottom: 0.75rem;
            padding: 0.85rem;
            background: #ffffff;
        }

        .appointments-table td,
        .queue-table td {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            border: 0;
            padding: 0.35rem 0;
        }

        .appointments-table td::before,
        .queue-table td::before {
            content: attr(data-label);
            font-weight: 800;
            color: var(--topps-muted);
        }
    }
</style>
@endpush

@section('content')
@php
    $facility = [
        'name' => 'Muhimbili National Hospital',
        'location' => 'Upanga, Dar es Salaam',
        'hours' => '8:00 AM - 8:00 PM',
        'capacity' => '45/60',
        'capacity_percent' => 75,
        'doctors' => 4,
        'nurses' => 8,
        'phone' => '+255 22 211 1234',
    ];

    $appointments = collect([
        ['time' => '09:00 AM', 'patient' => 'John M.', 'service' => 'General Medicine', 'status' => 'Confirmed', 'action' => 'Check-in'],
        ['time' => '09:30 AM', 'patient' => 'Sarah K.', 'service' => 'Pediatrics', 'status' => 'Waiting', 'action' => 'View'],
        ['time' => '10:00 AM', 'patient' => 'Ali H.', 'service' => 'Cardiology', 'status' => 'In Progress', 'action' => 'Complete'],
        ['time' => '10:30 AM', 'patient' => 'Fatma S.', 'service' => 'Maternity', 'status' => 'Cancelled', 'action' => 'Reschedule'],
        ['time' => '11:00 AM', 'patient' => 'James L.', 'service' => 'Dental', 'status' => 'Confirmed', 'action' => 'Check-in'],
        ['time' => '11:30 AM', 'patient' => 'Mary J.', 'service' => 'General Medicine', 'status' => 'Confirmed', 'action' => 'Check-in'],
    ]);

    $preRegistrations = [
        ['name' => 'John Doe', 'date' => 'Today, 08:45 AM', 'facility' => 'Muhimbili National Hospital', 'status' => 'Pending Review'],
        ['name' => 'Sara Komba', 'date' => 'Today, 09:05 AM', 'facility' => 'Mwananyamala Hospital', 'status' => 'Documents Needed'],
        ['name' => 'Ali Hassan', 'date' => 'Today, 09:18 AM', 'facility' => 'Muhimbili National Hospital', 'status' => 'Pending Review'],
        ['name' => 'Fatma Said', 'date' => 'Yesterday, 04:40 PM', 'facility' => 'Amana Hospital', 'status' => 'Pending Review'],
        ['name' => 'Peter Lucas', 'date' => 'Yesterday, 03:25 PM', 'facility' => 'Temeke Regional Hospital', 'status' => 'Documents Needed'],
    ];

    $queue = [
        ['number' => 1, 'patient' => 'Ali M.', 'arrival' => '09:15 AM', 'service' => 'General', 'wait' => '10 mins'],
        ['number' => 2, 'patient' => 'Sara K.', 'arrival' => '09:30 AM', 'service' => 'Pediatrics', 'wait' => '25 mins'],
        ['number' => 3, 'patient' => 'John J.', 'arrival' => '09:45 AM', 'service' => 'Lab', 'wait' => '15 mins'],
    ];

    $activities = [
        ['time' => '10:30 AM', 'icon' => 'fa-user-clock', 'text' => 'New pre-registration from John Doe', 'link' => 'Review'],
        ['time' => '10:15 AM', 'icon' => 'fa-check-circle', 'text' => 'Appointment #2345 completed by Dr. Smith', 'link' => 'Open'],
        ['time' => '10:00 AM', 'icon' => 'fa-vial', 'text' => 'Lab results uploaded for patient Sarah', 'link' => 'View'],
        ['time' => '09:45 AM', 'icon' => 'fa-sign-in-alt', 'text' => 'Patient Ali checked in for appointment', 'link' => 'Queue'],
        ['time' => '09:30 AM', 'icon' => 'fa-ban', 'text' => 'Appointment #2340 cancelled by patient', 'link' => 'Details'],
    ];
@endphp

<div class="container-fluid px-4 py-3 staff-dashboard">
    <div class="staff-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <p class="mb-1 text-muted-light small">Facility</p>
                <h1 class="h3 mb-2">{{ $facility['name'] }}</h1>
                <div class="text-muted-light">
                    <i class="fas fa-location-dot me-1"></i>{{ $facility['location'] }}
                    <span class="mx-2">|</span>
                    <i class="fas fa-clock me-1"></i><span id="staffClock">{{ now()->format('D, M d, Y h:i A') }}</span>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-light position-relative rounded-pill" data-bs-toggle="tooltip" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">6</span>
                </button>
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-md me-1"></i>{{ $user->name }} - Receptionist
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="staff-card staff-toolbar p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-lg-4">
                <label for="staffSearch" class="form-label small fw-bold">Search patients or appointments</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input id="staffSearch" type="search" class="form-control border-start-0" placeholder="Search by patient, service, or status">
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <label for="dashboardDate" class="form-label small fw-bold">Schedule date</label>
                <input id="dashboardDate" type="date" class="form-control" value="{{ now()->format('Y-m-d') }}">
            </div>
            <div class="col-6 col-lg-2">
                <label for="statusFilter" class="form-label small fw-bold">Status</label>
                <select id="statusFilter" class="form-select">
                    <option value="all">All statuses</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="waiting">Waiting</option>
                    <option value="in progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-12 col-lg-4">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" class="btn btn-soft" id="refreshStaffData"><i class="fas fa-rotate me-1"></i>Refresh</button>
                    <button type="button" class="btn btn-soft" id="exportSchedule"><i class="fas fa-file-export me-1"></i>Export</button>
                    <button type="button" class="btn btn-topps" id="printSchedule"><i class="fas fa-print me-1"></i>Print</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="staff-card staff-stat h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="staff-muted small mb-2">Total Appointments</p><div class="staff-stat-number">24</div></div>
                    <div class="staff-stat-icon"><i class="fas fa-calendar-day"></i></div>
                </div>
                <div class="staff-muted small mt-3">8 completed, 16 pending</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="staff-card staff-stat h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="staff-muted small mb-2">Awaiting Approval</p><div class="staff-stat-number">12</div></div>
                    <div class="staff-stat-icon"><i class="fas fa-user-clock"></i></div>
                </div>
                <div class="staff-muted small mt-3">Need review today</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="staff-card staff-stat h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="staff-muted small mb-2">In Queue</p><div class="staff-stat-number">7</div></div>
                    <div class="staff-stat-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="staff-muted small mt-3">Average wait: 25 mins</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="staff-card staff-stat h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="staff-muted small mb-2">Free Slots Today</p><div class="staff-stat-number">15</div></div>
                    <div class="staff-stat-icon"><i class="fas fa-hourglass-half"></i></div>
                </div>
                <div class="staff-muted small mt-3">Next slot: 2:30 PM</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="staff-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="staff-section-title"><i class="fas fa-calendar-day text-primary me-2"></i>Today's Appointments</h2>
                    <span class="badge rounded-pill status-confirmed" id="appointmentCount">{{ $appointments->count() }} shown</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle appointments-table mb-0">
                        <thead class="table-light">
                            <tr><th>Time</th><th>Patient Name</th><th>Service</th><th>Status</th><th class="text-end">Actions</th></tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            @foreach($appointments as $appointment)
                                @php
                                    $statusClass = match($appointment['status']) {
                                        'Confirmed' => 'status-confirmed',
                                        'Waiting' => 'status-waiting',
                                        'In Progress' => 'status-progress',
                                        'Completed' => 'status-completed',
                                        'Cancelled' => 'status-cancelled',
                                        default => 'status-waiting',
                                    };
                                @endphp
                                <tr data-status="{{ strtolower($appointment['status']) }}" data-search="{{ strtolower($appointment['patient'].' '.$appointment['service'].' '.$appointment['status']) }}">
                                    <td data-label="Time"><strong>{{ $appointment['time'] }}</strong></td>
                                    <td data-label="Patient">{{ $appointment['patient'] }}</td>
                                    <td data-label="Service">{{ $appointment['service'] }}</td>
                                    <td data-label="Status"><span class="status-badge {{ $statusClass }}">{{ $appointment['status'] }}</span></td>
                                    <td data-label="Actions" class="text-end">
                                        <button type="button" class="btn btn-sm btn-soft appointment-action">{{ $appointment['action'] }}</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="staff-card p-3 p-md-4 h-100">
                <h2 class="staff-section-title mb-3"><i class="fas fa-user-clock text-warning me-2"></i>Pending Pre-Registrations</h2>
                <div class="d-grid gap-3">
                    @foreach($preRegistrations as $registration)
                        <div class="border rounded-4 p-3 pre-reg-item">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <div class="fw-bold">{{ $registration['name'] }}</div>
                                    <div class="small staff-muted">{{ $registration['date'] }}</div>
                                    <div class="small staff-muted">{{ $registration['facility'] }}</div>
                                </div>
                                <span class="status-badge {{ $registration['status'] === 'Documents Needed' ? 'status-docs' : 'status-review' }}">{{ $registration['status'] }}</span>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button type="button" class="btn btn-sm btn-success pre-reg-action">Approve</button>
                                <button type="button" class="btn btn-sm btn-outline-danger pre-reg-action">Reject</button>
                                <button type="button" class="btn btn-sm btn-soft">View Details</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="staff-card p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="staff-section-title"><i class="fas fa-users text-primary me-2"></i>Patient Queue</h2>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-topps" id="callNextPatient"><i class="fas fa-bullhorn me-1"></i>Call Next</button>
                        <button type="button" class="btn btn-sm btn-soft" id="addWalkIn"><i class="fas fa-user-plus me-1"></i>Add Walk-in</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table queue-table align-middle mb-0">
                        <thead class="table-light"><tr><th>Queue #</th><th>Patient Name</th><th>Arrival Time</th><th>Service</th><th>Est. Wait</th></tr></thead>
                        <tbody id="queueBody">
                            @foreach($queue as $patient)
                                <tr>
                                    <td data-label="Queue #"><span class="badge rounded-pill bg-dark">#{{ $patient['number'] }}</span></td>
                                    <td data-label="Patient">{{ $patient['patient'] }}</td>
                                    <td data-label="Arrival">{{ $patient['arrival'] }}</td>
                                    <td data-label="Service">{{ $patient['service'] }}</td>
                                    <td data-label="Est. Wait">{{ $patient['wait'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="staff-card p-3 p-md-4 h-100">
                <h2 class="staff-section-title mb-3"><i class="fas fa-bolt text-primary me-2"></i>Quick Actions</h2>
                <div class="row g-3">
                    <div class="col-12 col-sm-6"><button type="button" class="quick-action"><i class="fas fa-plus-circle" style="background:#016a4e;"></i>New Appointment</button></div>
                    <div class="col-12 col-sm-6"><button type="button" class="quick-action"><i class="fas fa-sign-in-alt" style="background:#17a2b8;"></i>Check-in Patient</button></div>
                    <div class="col-12 col-sm-6"><button type="button" class="quick-action"><i class="fas fa-user-plus" style="background:#6f42c1;"></i>Add Walk-in</button></div>
                    <div class="col-12 col-sm-6"><button type="button" class="quick-action"><i class="fas fa-chart-bar" style="background:#6c757d;"></i>Generate Report</button></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="staff-card p-3 p-md-4 h-100">
                <h2 class="staff-section-title mb-3"><i class="fas fa-wave-square text-primary me-2"></i>Recent Activity</h2>
                <div class="d-grid gap-3" id="activityFeed">
                    @foreach($activities as $activity)
                        <div class="d-flex gap-3 align-items-start">
                            <div class="activity-dot"><i class="fas {{ $activity['icon'] }}"></i></div>
                            <div class="flex-grow-1">
                                <div class="small staff-muted">{{ $activity['time'] }}</div>
                                <div>{{ $activity['text'] }}</div>
                            </div>
                            <a href="#" class="small fw-bold text-decoration-none">{{ $activity['link'] }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="row g-4">
                <div class="col-12">
                    <div class="staff-card p-3 p-md-4">
                        <h2 class="staff-section-title mb-3"><i class="fas fa-hospital text-primary me-2"></i>Facility Info</h2>
                        <div class="fw-bold">{{ $facility['name'] }}</div>
                        <div class="staff-muted small mb-3">{{ $facility['location'] }} | {{ $facility['hours'] }}</div>
                        <div class="d-flex justify-content-between small mb-1"><span>Current capacity</span><strong>{{ $facility['capacity'] }} patients ({{ $facility['capacity_percent'] }}%)</strong></div>
                        <div class="capacity-bar mb-3"><span></span></div>
                        <div class="row g-2 small">
                            <div class="col-6"><i class="fas fa-user-doctor text-primary me-1"></i>{{ $facility['doctors'] }} doctors on duty</div>
                            <div class="col-6"><i class="fas fa-user-nurse text-primary me-1"></i>{{ $facility['nurses'] }} nurses on duty</div>
                            <div class="col-12"><i class="fas fa-phone text-primary me-1"></i>{{ $facility['phone'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="staff-card p-3 p-md-4">
                        <h2 class="staff-section-title mb-3"><i class="fas fa-clock text-primary me-2"></i>Upcoming Appointments</h2>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0"><strong>11:00 AM</strong> - James Wilson <span class="staff-muted">(Cardiology)</span></div>
                            <div class="list-group-item px-0"><strong>11:30 AM</strong> - Mary Joseph <span class="staff-muted">(General Medicine)</span></div>
                            <div class="list-group-item px-0"><strong>12:00 PM</strong> - Peter Lucas <span class="staff-muted">(Dental)</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="staff-card p-3 p-md-4">
                <h2 class="staff-section-title mb-3"><i class="fas fa-chart-line text-primary me-2"></i>Performance Metrics</h2>
                <div class="row g-3">
                    <div class="col-6 col-lg-3"><div class="border rounded-4 p-3"><div class="fw-bold">8/24</div><div class="small staff-muted">Completed appointments</div></div></div>
                    <div class="col-6 col-lg-3"><div class="border rounded-4 p-3"><div class="fw-bold">25 mins</div><div class="small staff-muted">Average wait time</div></div></div>
                    <div class="col-6 col-lg-3"><div class="border rounded-4 p-3"><div class="fw-bold">94%</div><div class="small staff-muted">Patient satisfaction</div></div></div>
                    <div class="col-6 col-lg-3"><div class="border rounded-4 p-3"><div class="fw-bold">85%</div><div class="small staff-muted">On-time rate</div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const staffSearch = document.getElementById('staffSearch');
    const statusFilter = document.getElementById('statusFilter');
    const appointmentRows = Array.from(document.querySelectorAll('#appointmentsTableBody tr'));
    const appointmentCount = document.getElementById('appointmentCount');

    function updateClock() {
        const clock = document.getElementById('staffClock');
        if (!clock) return;
        clock.textContent = new Intl.DateTimeFormat('en-TZ', {
            weekday: 'short',
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        }).format(new Date());
    }

    function filterAppointments() {
        const query = (staffSearch?.value || '').toLowerCase().trim();
        const status = statusFilter?.value || 'all';
        let visible = 0;

        appointmentRows.forEach((row) => {
            const matchesSearch = !query || row.dataset.search.includes(query);
            const matchesStatus = status === 'all' || row.dataset.status === status;
            const shouldShow = matchesSearch && matchesStatus;
            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visible += 1;
        });

        if (appointmentCount) {
            appointmentCount.textContent = `${visible} shown`;
        }
    }

    document.querySelectorAll('.appointment-action').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('tr');
            const badge = row.querySelector('.status-badge');
            const action = button.textContent.trim();

            if (action === 'Check-in') {
                row.dataset.status = 'waiting';
                badge.className = 'status-badge status-waiting';
                badge.textContent = 'Waiting';
                button.textContent = 'View';
            } else if (action === 'Complete') {
                row.dataset.status = 'completed';
                badge.className = 'status-badge status-completed';
                badge.textContent = 'Completed';
                button.textContent = 'Done';
                button.disabled = true;
            } else if (action === 'Reschedule') {
                alert('Reschedule flow is ready for integration.');
            } else {
                alert('Patient details preview is ready for integration.');
            }

            row.dataset.search = row.textContent.toLowerCase();
            filterAppointments();
        });
    });

    document.querySelectorAll('.pre-reg-action').forEach((button) => {
        button.addEventListener('click', () => {
            const item = button.closest('.pre-reg-item');
            const badge = item.querySelector('.status-badge');
            if (button.textContent.trim() === 'Approve') {
                badge.className = 'status-badge status-completed';
                badge.textContent = 'Approved';
            } else {
                badge.className = 'status-badge status-cancelled';
                badge.textContent = 'Rejected';
            }
        });
    });

    document.getElementById('callNextPatient')?.addEventListener('click', () => {
        const first = document.querySelector('#queueBody tr');
        if (!first) {
            alert('No patients in queue.');
            return;
        }
        alert(`Calling ${first.children[1].textContent.trim()} to the service desk.`);
        first.remove();
    });

    document.getElementById('addWalkIn')?.addEventListener('click', () => {
        const body = document.getElementById('queueBody');
        const count = body.querySelectorAll('tr').length + 1;
        body.insertAdjacentHTML('beforeend', `
            <tr>
                <td data-label="Queue #"><span class="badge rounded-pill bg-dark">#${count}</span></td>
                <td data-label="Patient">Walk-in Patient</td>
                <td data-label="Arrival">Now</td>
                <td data-label="Service">General</td>
                <td data-label="Est. Wait">30 mins</td>
            </tr>
        `);
    });

    document.getElementById('refreshStaffData')?.addEventListener('click', () => {
        updateClock();
        alert('Dashboard data refreshed.');
    });

    document.getElementById('exportSchedule')?.addEventListener('click', () => {
        alert('Export prepared. Connect this button to PDF or Excel generation when backend reporting is ready.');
    });

    document.getElementById('printSchedule')?.addEventListener('click', () => window.print());

    staffSearch?.addEventListener('input', filterAppointments);
    statusFilter?.addEventListener('change', filterAppointments);
    document.getElementById('dashboardDate')?.addEventListener('change', () => {
        alert('Date changed. Backend schedule loading can be connected here.');
    });

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
    updateClock();
    setInterval(updateClock, 30000);
    setInterval(() => document.getElementById('refreshStaffData')?.classList.add('border-success'), 30000);
</script>
@endpush
