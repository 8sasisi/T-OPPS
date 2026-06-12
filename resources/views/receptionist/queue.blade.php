@extends('layouts.app')

@section('title', 'Queue Management')

@include('receptionist.partials.styles')

@section('content')
@php
    $statusClass = fn ($status) => match ($status) {
        'Pending'   => 'text-warning',   // Add this case
        'Confirmed' => 'text-success',
        'Cancelled' => 'text-danger',
        'Completed' => 'text-primary',
        default     => 'text-secondary', // Always provide a default case
    };
@endphp


<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Queue Management | Muhimbili National Hospital'])

    <section class="topps-panel mb-3">
        <div class="topps-panel-head">
            <h2>Queue Controls</h2>
            <button type="button" class="topps-btn topps-btn-yellow" id="callNextPatient">Call Next Patient</button>
        </div>
        <div class="topps-muted">Manage waiting patients and check-ins for the service desk.</div>
    </section>

    <section class="topps-panel">
        <div class="table-responsive">
            <table class="table topps-table">
                <thead><tr><th>Type</th><th>Patient</th><th>Status</th><th>Action</th></tr></thead>
<tbody id="queueRows">
                     @php $counter = 1; @endphp
                     @foreach($queue as $row)
                         <tr>
                             <td data-label="#">{{ $counter++ }}</td>
                             <td data-label="Type">{{ $row['type'] }}</td>
                             <td data-label="Patient" class="queue-patient">{{ $row['patient'] }}</td>
                             <td data-label="Status"><span class="topps-status {{ $statusClass($row['status']) }}">{{ $row['status'] }}</span></td>
                             <td data-label="Action"><button type="button" class="topps-btn topps-btn-soft" onclick="alert('Check-in selected')">Check-in</button></td>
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
        document.getElementById('callNextPatient')?.addEventListener('click', () => {
            const next = document.querySelector('#queueRows .queue-patient');
            alert(next ? `Calling next patient: ${next.textContent.trim()}` : 'No patient in queue');
        });
    });
</script>
@endpush
