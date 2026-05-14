Route::middleware(['auth', 'verified', 'role:patient'])->prefix('patient')->group(function () {
    Route::get('/records', [App\Http\Controllers\Patient\MedicalRecordController::class, 'index'])->name('patient.records.index');
});
Route::middleware(['auth', 'verified', 'role:patient'])->prefix('patient')->group(function () {
    Route::get('/records', [App\Http\Controllers\Patient\MedicalRecordController::class, 'index'])->name('patient.records.index');
});
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #eef4f0; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color: #1a2e28; font-weight: 700;">My Medical Records</h2>
                <span class="badge" style="background-color: #c8f0e3; color: #016a4e; padding: 0.5rem 1rem; border-radius: 2rem;">
                    <i class="fas fa-lock me-1"></i> AES-256 Encrypted
                </span>
            </div>

            <div class="card border-0" style="border-radius: 1.5rem; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs border-0" id="recordTabs" role="tablist" style="background: linear-gradient(135deg, #015c46, #023e30);">
                        @php
                            $types = [
                                'lab_result' => ['label' => 'Lab Results', 'icon' => 'fa-vial'],
                                'prescription' => ['label' => 'Prescriptions', 'icon' => 'fa-pills'],
                                'vaccination' => ['label' => 'Vaccination History', 'icon' => 'fa-syringe'],
                                'visit' => ['label' => 'Visit History', 'icon' => 'fa-hospital-user'],
                                'radiology' => ['label' => 'Radiology Reports', 'icon' => 'fa-x-ray'],
                                'doctor_note' => ['label' => 'Doctor\'s Notes', 'icon' => 'fa-sticky-note'],
                            ];
                        @endphp

                        @foreach($types as $key => $type)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link border-0 text-white {{ $loop->first ? 'active' : '' }}" 
                                        id="{{ $key }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $key }}" 
                                        type="button" role="tab" style="padding: 1.25rem 1.5rem; opacity: {{ $loop->first ? '1' : '0.8' }}; transition: all 0.3s ease;">
                                    <i class="fas {{ $type['icon'] }} me-2"></i> {{ $type['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-body p-4" style="background-color: #ffffff;">
                    <div class="tab-content" id="recordTabsContent">
                        @foreach($types as $key => $type)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $key }}" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table align-middle" style="border-collapse: separate; border-spacing: 0 10px;">
                                        <thead>
                                            <tr style="color: #1f4e3f; border-bottom: 2px solid #dde9e3;">
                                                <th class="ps-3">Date</th>
                                                <th>Description / Title</th>
                                                <th>Facility / Doctor</th>
                                                <th class="text-end pe-3">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($groupedRecords->get($key, []) as $record)
                                                <tr style="background-color: #f8fbf9; border: 1px solid #e2ede7; border-radius: 0.5rem;">
                                                    <td class="ps-3" style="color: #2c4a3e; font-weight: 500;">
                                                        {{ $record->created_at->format('d M, Y') }}
                                                    </td>
                                                    <td style="color: #1e4a3b;">{{ $record->data['title'] ?? 'Medical Entry' }}</td>
                                                    <td style="color: #1e4a3b;">{{ $record->data['provider'] ?? 'T-OPPS Facility' }}</td>
                                                    <td class="text-end pe-3">
                                                        <button class="btn btn-sm" style="background-color: #016a4e; color: #ffffff; border-radius: 2rem; padding: 0.4rem 1.2rem;">
                                                            View Details
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="fas fa-folder-open fa-3x mb-3" style="color: #8faa9e;"></i>
                                                            <p style="color: #1f4e3f;">No {{ strtolower($type['label']) }} records found.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3" style="background: linear-gradient(95deg, #0b2f25, #015c46); border-radius: 1rem; color: #ffffff;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield-alt fa-2x me-3" style="color: #fed700;"></i>
                    <div>
                        <h6 class="mb-1">T-OPPS Secure Access</h6>
                        <small style="opacity: 0.85;">Sensitive fields are encrypted via AES-256. For your security, always log out after viewing your medical records.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link.active {
        background-color: #ffffff !important;
        color: #016a4e !important;
        border-radius: 0 !important;
        font-weight: 600;
        opacity: 1 !important;
    }
    .table tr { transition: transform 0.2s ease; }
    .table tr:hover { transform: scale(1.005); }
</style>
@endsection
