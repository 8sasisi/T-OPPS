@extends('layouts.app')

@section('content')
<div class="container py-5" style="background-color: #eef4f0; min-height: 100vh;">
    <div class="row mb-4">
        <div class="col-12">
            <h2 style="color: #1a2e28; font-weight: 700;">My Health Records</h2>
            <p style="color: #1e4a3b;">Access your clinical history and diagnostic results securely.</p>
        </div>
    </div>

    @php
        $categories = [
            'lab' => ['title' => 'Lab Results', 'icon' => 'bi-microscope', 'desc' => 'CBC, Cholesterol, Glucose, etc.'],
            'prescription' => ['title' => 'Prescriptions', 'icon' => 'bi-capsule', 'desc' => 'Medications prescribed by doctors.'],
            'vaccine' => ['title' => 'Vaccination History', 'icon' => 'bi-patch-check', 'desc' => 'BCG, Polio, COVID-19, etc.'],
            'visit' => ['title' => 'Visit History', 'icon' => 'bi-calendar-check', 'desc' => 'Past hospital visit logs.'],
            'discharge' => ['title' => 'Discharge Summary', 'icon' => 'bi-file-earmark-medical', 'desc' => 'Hospitalization summaries.'],
            'radiology' => ['title' => 'Radiology Reports', 'icon' => 'bi-x-ray', 'desc' => 'X-ray, Ultrasound, CT Scan results.'],
            'note' => ['title' => 'Doctor\'s Notes', 'icon' => 'bi-journal-text', 'desc' => 'Clinical instructions and advice.'],
        ];
    @endphp

    <div class="row g-4">
        @foreach($categories as $key => $cat)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0" style="border-radius: 1.5rem; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05); background-color: #ffffff;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 rounded-circle me-3" style="background-color: #c8f0e3; color: #016a4e;">
                            <i class="{{ $cat['icon'] }} fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #1a2e28; font-weight: 600;">{{ $cat['title'] }}</h5>
                            <small style="color: #8faa9e;">{{ $cat['desc'] }}</small>
                        </div>
                    </div>

                    <div class="records-preview">
                        @if(isset($records[$key]) && $records[$key]->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($records[$key]->take(2) as $record)
                                <a href="{{ route('patient.medical-records.show', $record) }}" class="list-group-item list-group-item-action px-0 border-0 d-flex justify-content-between align-items-center" style="background: transparent;">
                                    <div>
                                        <div style="color: #1e4a3b; font-weight: 500; font-size: 0.95rem;">{{ $record->title }}</div>
                                        <small style="color: #8faa9e;">{{ $record->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <i class="bi bi-chevron-right" style="color: #016a4e;"></i>
                                </a>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('patient.medical-records.index', ['category' => $key]) }}" class="text-decoration-none fw-bold" style="color: #016a4e; font-size: 0.85rem;">
                                    VIEW ALL <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="mb-0" style="color: #8faa9e; font-style: italic; font-size: 0.9rem;">No records found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Security Banner -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="p-4 text-white" style="background: linear-gradient(95deg, #0b2f25, #015c46); border-radius: 1.5rem;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-shield-lock-fill fs-1 me-4" style="color: #fed700;"></i>
                    <div>
                        <h5 class="mb-1">Secure Data Transmission</h5>
                        <p class="mb-0 opacity-75">All medical records are protected with AES-256 bit encryption and TLS 1.3 in compliance with Tanzanian health data standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection