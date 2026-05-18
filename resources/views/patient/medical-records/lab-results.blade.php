@extends('layouts.app')

@section('title', 'Laboratory Results')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Laboratory Results</h1>
            <p class="mb-0 text-muted small">Review the latest lab reports uploaded for your care.</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    @if ($records->isEmpty())
        <div class="card card-custom bg-white p-5 text-center">
            <div class="mb-3">
                <i class="fas fa-vial" style="font-size: 3.5rem; color: #dde9e3;"></i>
            </div>
            <h5 class="text-muted mb-2">No Laboratory Results Found</h5>
            <p class="text-muted mb-4 small">
                Your lab results will appear here when they are uploaded by your healthcare provider.
            </p>
            <span class="badge" style="background: #c8f0e3; color: #016a4e;">
                <i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted
            </span>
        </div>
    @else
        <div class="card card-custom bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Title</th>
                                <th class="d-none d-md-table-cell">Provider</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td><strong>{{ $record->created_at->format('M d, Y') }}</strong></td>
                                <td>{{ $record->title }}</td>
                                <td class="d-none d-md-table-cell text-muted">{{ $record->staff?->name ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('patient.medical-records.show', $record) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    @endif
</div>
@endsection
