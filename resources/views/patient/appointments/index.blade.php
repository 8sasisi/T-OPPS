@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="container-fluid px-4 py-3">
    <h1 class="h4 h-md-3 mb-4">My Appointments</h1>
    
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="mb-4">
        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">
            <i class="fas fa-calendar-plus me-2"></i>Book New Appointment
        </a>
    </div>
    
    @if ($appointments->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            You have no appointments yet. <a href="{{ route('patient.appointments.create') }}" class="alert-link">Book your first appointment</a>.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appointment)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($appointment->preferred_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->preferred_time)->format('h:i A') }}</td>
                            <td>{{ $appointment->service_type }}</td>
                            <td>
                                <span class="badge 
                                    @if ($appointment->status === 'pending') bg-warning text-dark
                                    @elseif ($appointment->status === 'confirmed') bg-success
                                    @elseif ($appointment->status === 'completed') bg-info
                                    @elseif ($appointment->status === 'cancelled') bg-secondary
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if ($appointment->status === 'pending')
                                    <a href="#" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('patient.appointments.destroy', $appointment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection