@extends('layouts.app')

@section('title', 'Receptionist Appointments')

@include('receptionist.partials.styles')

@section('content')
@php
    $statusClass = fn ($status) => match (strtolower($status)) {
        'accepted', 'confirmed', 'in progress' => 'progress',
        'completed' => 'completed',
        'cancelled', 'canceled' => 'cancelled',
        default => 'waiting',
    };
@endphp

<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Appointments | Muhimbili National Hospital'])

    <section class="topps-panel">
        <div class="topps-panel-head">
            <div>
                <h2>{{ $selectedAppointmentGroup['label'] }} Appointments</h2>
                <div class="topps-muted">{{ $selectedAppointmentGroup['description'] }}</div>
            </div>
            <span class="topps-badge">{{ $selectedAppointments->count() }} records</span>
        </div>

        @if($selectedAppointments->isEmpty())
            <div class="topps-empty-state">
                No {{ strtolower($selectedAppointmentGroup['label']) }} appointments found.
            </div>
        @else
            <div class="table-responsive">
                <table class="table topps-table mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($selectedAppointments as $appointment)
                            <tr>
                                <td data-label="Date">{{ $appointment['date'] }}</td>
                                <td data-label="Time">{{ $appointment['time'] }}</td>
                                <td data-label="Patient">
                                    <span class="u-truncate d-block">{{ $appointment['patient'] }}</span>
                                </td>
                                <td data-label="Service">
                                    <span class="u-truncate d-block">{{ $appointment['service'] }}</span>
                                </td>
                                <td data-label="Status">
                                    <span class="topps-status {{ $statusClass($appointment['status_key']) }}">
                                        {{ $appointment['status'] }}
                                    </span>
                                </td>
                                <td data-label="Action" class="topps-action-cell">
                                    <button type="button" class="topps-btn topps-btn-soft" onclick="alert('Appointment opened')">View</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
