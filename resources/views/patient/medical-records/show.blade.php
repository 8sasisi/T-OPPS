@extends('layouts.app')

@section('title', 'Medical Record Details')

@section('content')
<div class="container-fluid px-4 py-3">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('patient.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patient.medical-records.index') }}">Medical Records</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $medicalRecord->title }}</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">{{ $medicalRecord->title }}</h1>
            <p class="mb-0 text-muted small">
                <i class="fas fa-folder-open me-1"></i>{{ ucfirst($medicalRecord->type) }}
                <span class="mx-2">&bull;</span>{{ $medicalRecord->created_at->format('F d, Y') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('patient.medical-records.index') }}" class="btn btn-outline-primary rounded-pill">
                <i class="fas fa-list me-2"></i>All Records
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
                    <i class="fas fa-file-medical-alt text-primary me-2"></i>Record Details
                </h5>
                @if ($medicalRecord->content)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Clinical Notes</label>
                        <div class="p-3 rounded" style="background:#f0f9f5; border:1px solid #dde9e3; min-height:120px;">
                            {{ $medicalRecord->content }}
                        </div>
                    </div>
                @endif
                @if ($medicalRecord->metadata)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Additional Information</label>
                        <div class="p-3 rounded" style="background:#f0f9f5; border:1px solid #dde9e3;">
                            <ul class="mb-0 ps-3">
                                @foreach ($medicalRecord->metadata as $key => $value)
                                    <li><strong class="me-1">{{ ucwords(str_replace('_', ' ', (string) $key)) }}:</strong> {{ $value }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                @if ($medicalRecord->attachment_path)
                    <div>
                        <label class="form-label fw-semibold">Attachment</label>
                        <a href="{{ Storage::url($medicalRecord->attachment_path) }}" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="fas fa-download me-2"></i>Download File
                        </a>
                    </div>
                @endif
                <span class="badge mt-2" style="background:#c8f0e3; color:#016a4e;"><i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted</span>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="mb-3 d-flex align-items-center">
                    <i class="fas fa-user-md text-primary me-2"></i>Provider Info
                </h5>
                <p class="small text-muted mb-1">Uploaded by</p>
                <p class="fw-semibold mb-1">{{ $medicalRecord->staff?->name ?? 'Unknown Provider' }}</p>
                <p class="small text-muted mb-3">Record ID: #{{ $medicalRecord->id }}</p>
                <hr style="border-color:#e2ede7;">
                <p class="small text-muted mb-1">Date Created</p>
                <p class="fw-semibold">{{ $medicalRecord->created_at->format('F d, Y \a\t h:i A') }}</p>
                <p class="small text-muted mb-1 mt-3">Last Updated</p>
                <p class="fw-semibold">{{ $medicalRecord->updated_at->format('F d, Y \a\t h:i A') }}</p>
                <span class="badge mt-2" style="background:#c8f0e3; color:#016a4e;"><i class="fas fa-shield-alt me-1"></i>TLS 1.3 Secure</span>
            </div>
        </div>
    </div>
</div>
@endsection
