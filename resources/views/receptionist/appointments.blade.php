@extends('layouts.app')

@php use App\Models\Appointment; @endphp

@section('title', 'Receptionist Appointments')

@include('receptionist.partials.styles')

@section('content')
@php
    $user = auth()->user();
    $todayDate = now()->format('Y-m-d');
    $appointments = Appointment::with('user')
        ->whereDate('preferred_date', $todayDate)
        ->orderBy('preferred_time')
        ->get()
        ->map(function (Appointment $appointment) {
            return [
                'time' => $appointment->preferred_time ?: 'TBA',
                'patient' => $appointment->user?->name ?? 'Unknown',
                'service' => $appointment->service_type ? ucwords(str_replace(['_', '-'], ' ', $appointment->service_type)) : 'General Service',
                'status' => ucfirst($appointment->status ?: 'Pending'),
            ];
        });
    $statusClass = fn ($status) => match ($status) {
        'In Progress' => 'progress',
        'Completed' => 'completed',
        'Cancelled' => 'cancelled',
        default => 'waiting',
    };
@endphp

<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Appointments | Muhimbili National Hospital'])

    <section class="topps-panel mb-3">
        <div class="topps-filter-row">
            <div>
                <label class="form-label fw-bold small" for="appointmentSearch">Search</label>
                <input class="form-control topps-input" id="appointmentSearch" type="search" placeholder="Search patient or service">
            </div>
            <div>
                <label class="form-label fw-bold small" for="appointmentDate">Date</label>
                <input class="form-control topps-input" id="appointmentDate" type="date" value="2026-03-06">
            </div>
            <div>
                <label class="form-label fw-bold small" for="appointmentStatus">Status</label>
                <select class="form-select topps-select" id="appointmentStatus">
                    <option value="all">All statuses</option>
                    <option value="waiting">Waiting</option>
                    <option value="in progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="topps-filter-actions">
                <button type="button" class="topps-btn" onclick="window.print()">Print</button>
            </div>
        </div>
    </section>

    <section class="topps-panel">
<div class="topps-panel-head">
    <h2>Today's Appointments</h2>
    <span class="topps-badge">{{ $appointments->count() }} booked</span>
</div>
        <div class="table-responsive">
            <table class="table topps-table">
                <thead><tr><th>Time</th><th>Patient</th><th>Service</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="appointmentRows">
                    @foreach($appointments as $appointment)
                        <tr data-search="{{ strtolower($appointment['patient'].' '.$appointment['service']) }}" data-status="{{ strtolower($appointment['status']) }}">
<td data-label="Time">{{ $appointment['time'] }}</td>
<td data-label="Patient"><span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $appointment['patient'] }}</span></td>
<td data-label="Service"><span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $appointment['service'] }}</span></td>
<td data-label="Status"><span class="topps-status {{ $statusClass($appointment['status']) }}">{{ $appointment['status'] }}</span></td>
                            <td data-label="Action" class="topps-action-cell"><button type="button" class="topps-btn topps-btn-soft" onclick="alert('Appointment opened')">View</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const search = document.getElementById('appointmentSearch');
        const status = document.getElementById('appointmentStatus');
        const rows = Array.from(document.querySelectorAll('#appointmentRows tr'));
        function applyFilters() {
            const query = (search.value || '').toLowerCase().trim();
            const selected = status.value;
            rows.forEach((row) => {
                const show = (!query || row.dataset.search.includes(query)) && (selected === 'all' || row.dataset.status === selected);
                row.style.display = show ? '' : 'none';
            });
        }
        search.addEventListener('input', applyFilters);
        status.addEventListener('change', applyFilters);
    });
</script>
@endpush
