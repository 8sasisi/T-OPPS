@extends('layouts.app')

@section('title', 'Vaccination Details')

@section('content')
<div class="container-fluid px-4 py-3">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patient.vaccinations.index') }}">Vaccination History</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $vaccination->title }}</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">{{ $vaccination->title }}</h1>
            <p class="mb-0 text-muted small">
                <i class="fas fa-calendar me-1"></i>Administered on {{ $vaccination->created_at->format('F d, Y') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('patient.vaccinations.index') }}" class="btn btn-outline-primary rounded-pill">
                <i class="fas fa-list me-2"></i>All Vaccines
            </a>
            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-syringe text-primary me-2"></i>Vaccination Detail
                </h5>
                @if ($vaccination->content)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Clinical Notes</label>
                        <div class="p-3 rounded" style="background:#f0f9f5; border:1px solid #dde9e3; min-height:120px;">
                            {{ $vaccination->content }}
                        </div>
                    </div>
                @endif
                @if ($vaccination->metadata)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Vaccination Details</label>
                        <div class="p-3 rounded" style="background:#f0f9f5; border:1px solid #dde9e3;">
                            <ul class="mb-0 ps-3">
                                @foreach ($vaccination->metadata as $key => $value)
                                    <li class="mb-1">
                                        <strong class="me-1">{{ ucwords(str_replace('_', ' ', (string) $key)) }}:</strong> {{ $value }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                @if ($vaccination->attachment_path)
                    <div>
                        <label class="form-label fw-semibold">Document</label>
                        <a href="{{ Storage::url($vaccination->attachment_path) }}" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm">
                            <i class="fas fa-download me-2"></i>Download Record
                        </a>
                    </div>
                @endif
                <span class="badge mt-3" style="background:#c8f0e3; color:#016a4e;"><i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted</span>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card card-custom bg-white p-4 h-100 mb-3">
                <h5 class="mb-3 d-flex align-items-center"><i class="fas fa-user-md text-primary me-2"></i>Provider</h5>
                <p class="small text-muted mb-1">Administered by</p>
                <p class="fw-semibold mb-1">{{ $vaccination->staff?->name ?? 'Unknown Provider' }}</p>
                <hr style="border-color:#e2ede7;">
                <p class="small text-muted mb-1">Record ID</p>
                <p class="fw-semibold">#{{ $vaccination->id }}</p>
            </div>
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center"><i class="fas fa-history text-primary me-2"></i>Timeline</h5>
                <div class="d-flex align-items-center gap-3 small text-muted mb-2">
                    <i class="fas fa-plus-circle text-success"></i>
                    <span>Recorded on {{ $vaccination->created_at->format('F d, Y') }}</span>
                </div>
                <div class="d-flex align-items-center gap-3 small text-muted">
                    <i class="fas fa-edit text-primary"></i>
                    <span>Last updated {{ $vaccination->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
