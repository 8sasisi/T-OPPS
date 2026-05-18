@extends('layouts.app')

@section('title', 'Vaccination History')

@section('content')
<div class="container-fluid px-4 py-3">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1"><i class="fas fa-syringe text-primary me-2"></i>Vaccination History</h1>
            <p class="mb-0 text-muted small">Your immunisation records and vaccine history</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="card mb-4" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border: 1px solid #dde9e3;">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div class="p-3 rounded-circle" style="background:#c8f0e3; color:#016a4e;">
                        <i class="fas fa-syringe" style="font-size:1.6rem;"></i>
                    </div>
                </div>
                <div class="col">
                    <h6 class="mb-1 text-primary">Keep Your Vaccinations Up to Date</h6>
                    <p class="mb-0 small text-muted">
                        Your vaccination records are securely stored and shared only with your healthcare providers when requested.
                    </p>
                </div>
                <div class="col-auto text-end">
                    <span class="badge" style="background:#016a4e; color:white; font-size:1rem; padding:0.5rem 1rem;">
                        {{ $vaccinations->total() }} {{ $vaccinations->total() === 1 ? 'Vaccine' : 'Vaccines' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if ($vaccinations->isEmpty())
        <div class="card card-custom bg-white p-5 text-center">
            <div class="mb-3">
                <i class="fas fa-syringe" style="font-size: 3.5rem; color: #dde9e3;"></i>
            </div>
            <h5 class="text-muted mb-2">No Vaccination Records Yet</h5>
            <p class="text-muted mb-4 small">
                Vaccination records will appear here once entered by your healthcare provider during a clinic visit.
            </p>
            <span class="badge" style="background: #c8f0e3; color: #016a4e;">
                <i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted
            </span>
        </div>
    @else
        <div class="card card-custom bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Vaccine</th>
                                <th class="d-none d-sm-table-cell">Date Administered</th>
                                <th class="d-none d-md-table-cell">Provider</th>
                                <th class="d-none d-md-table-cell">Next Due</th>
                                <th class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($vaccinations as $vaccination)
                            @php $dueDate = $vaccination->metadata['next_due'] ?? null; @endphp
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $vaccination->title }}</span>
                                    <br><small class="text-muted">Recorded {{ $vaccination->created_at->format('M d, Y') }}</small>
                                </td>
                                <td class="d-none d-sm-table-cell">{{ $vaccination->created_at->format('M d, Y') }}</td>
                                <td class="d-none d-md-table-cell text-muted">{{ $vaccination->staff?->name ?? '—' }}</td>
                                <td class="d-none d-md-table-cell">
                                    @php $isOverdue = $dueDate && \Carbon\Carbon::parse($dueDate)->isPast(); @endphp
                                    @if ($dueDate)
                                        <span class="badge"
                                              style="background:@if($isOverdue)#fff3cd @else #d4edda @endif;
                                                     color:@if($isOverdue)#856404 @else #155724 @endif;">
                                            {{ \Carbon\Carbon::parse($dueDate)->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('patient.vaccinations.show', $vaccination) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $vaccinations->links() }}</div>
            </div>
        </div>
    @endif

    <div class="mt-3 text-center">
        <span class="badge px-3 py-2" style="background:#c8f0e3; color:#016a4e;">
            <i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted
            <span class="mx-2">&bull;</span>
            <i class="fas fa-lock me-1"></i>TLS 1.3 Secure
        </span>
    </div>
</div>
@endsection
