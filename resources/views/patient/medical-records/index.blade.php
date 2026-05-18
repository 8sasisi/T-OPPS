@extends('layouts.app')

@section('title', 'Medical Records')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Medical Records</h1>
            <p class="mb-0 text-muted small">View your lab results, prescriptions, and clinical notes</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    @if ($records->isEmpty())
        <div class="card card-custom bg-white p-5 text-center">
            <div class="mb-3">
                <i class="fas fa-file-medical" style="font-size: 3.5rem; color: #dde9e3;"></i>
            </div>
            <h5 class="text-muted mb-2">No Medical Records Found</h5>
            <p class="text-muted mb-4 small">
                Your medical records, lab results, and prescriptions will appear here once uploaded by our healthcare team.
            </p>
            <span class="badge" style="background: #c8f0e3; color: #016a4e;">
                <i class="fas fa-shield-alt me-1"></i>AES-256 Encrypted
            </span>
        </div>
    @else
        <!-- Record type summary cards -->
        <div class="row g-3 mb-4">
            @php $typeCounts = $records->getCollection()->groupBy('type')->map->count(); @endphp
            @foreach (['lab' => 'Lab Results', 'prescription' => 'Prescriptions', 'vaccine' => 'Vaccinations', 'visit' => 'Visit Notes'] as $type => $label)
                @php $count = $typeCounts->get($type, 0); @endphp
                <div class="col-6 col-md-3">
                    <div class="card card-custom bg-white p-3 text-center h-100">
                        <i class="fas
                            @if($type === 'lab')       fa-vial
                            @elseif($type === 'prescription') fa-pills
                            @elseif($type === 'vaccine')   fa-syringe
                            @else                           fa-stethoscope
                            @endif mb-2"
                           style="font-size:1.5rem; color: #016a4e;"></i>
                        <h6 class="mb-1">{{ $label }}</h6>
                        <span class="badge" style="background:#f0f9f5; color:#016a4e;">{{ $count }} {{ $count === 1 ? 'record' : 'records' }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Records table -->
        <div class="card card-custom bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th class="d-none d-md-table-cell">Provider</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td><strong>{{ $record->created_at->format('M d, Y') }}</strong></td>
                                <td><span class="badge" style="background:#f0f9f5; color:#016a4e;">{{ ucfirst($record->type) }}</span></td>
                                <td>{{ $record->title }}</td>
                                <td class="d-none d-md-table-cell text-muted">{{ $record->staff?->name ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('patient.medical-records.show', $record) }}"
                                       class="btn btn-sm btn-outline-primary rounded-pill">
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
