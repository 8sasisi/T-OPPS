@extends('layouts.app')

@section('title', 'Book Appointment')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Book Appointment</h1>
            <p class="mb-0 text-muted small">Select your preferred service, date, time, and facility</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Exclusion Notice -->
    <div class="alert alert-info mb-4">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Note:</strong> Basic screening and routine measurements are available as
        <strong>walk-in services</strong> and cannot be booked online.
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <form action="{{ route('patient.appointments.store') }}" method="POST" id="appointmentForm">
        @csrf

        <!-- Row 1: Service | Date | Time (3-across on lg) -->
        <div class="row g-3 g-md-4 mb-3">

            <div class="col-12 col-md-6 col-lg-4">
                <div class="mb-0">
                    <label for="service_type" class="form-label fw-semibold">
                        Service Type <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="service_type" name="service_type" required>
                        <option value="">Select Service Type</option>
                        @foreach ($services as $service)
                            <option value="{{ $service }}">{{ $service }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Choose the clinical service you need.</div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="mb-0">
                    <label for="preferred_date" class="form-label fw-semibold">
                        Preferred Date <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           class="form-control"
                           id="preferred_date"
                           name="preferred_date"
                           required
                           min="{{ date('Y-m-d') }}">
                    <div class="form-text">Select your preferred visit date.</div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="mb-0">
                    <label for="preferred_time" class="form-label fw-semibold">
                        Preferred Time <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="preferred_time" name="preferred_time" required>
                        <option value="">Select Time</option>
                        <option value="09:00">09:00 AM</option><option value="09:30">09:30 AM</option>
                        <option value="10:00">10:00 AM</option><option value="10:30">10:30 AM</option>
                        <option value="11:00">11:00 AM</option><option value="11:30">11:30 AM</option>
                        <option value="12:00">12:00 PM</option><option value="12:30">12:30 PM</option>
                        <option value="14:00">02:00 PM</option><option value="14:30">02:30 PM</option>
                        <option value="15:00">03:00 PM</option><option value="15:30">03:30 PM</option>
                        <option value="16:00">04:00 PM</option><option value="16:30">04:30 PM</option>
                    </select>
                    <div class="form-text">Choose an available time slot.</div>
                </div>
            </div>
        </div>

        <!-- Row 2: Reason (full width) -->
        <div class="row g-3 g-md-4 mb-3">
            <div class="col-12">
                <div class="mb-0">
                    <label for="reason" class="form-label fw-semibold">Reason for Visit</label>
                    <textarea class="form-control"
                              id="reason"
                              name="reason"
                              rows="4"
                              placeholder="Briefly describe your symptoms or the purpose of this appointment…"></textarea>
                </div>
            </div>
        </div>

        <!-- Row 3: Facility section -->
        <div class="row g-3 g-md-4 mb-4">
            <div class="col-12 col-md-6 col-lg-4">
                <!-- Region -->
                <div class="mb-3">
                    <label for="facility_region" class="form-label fw-semibold">
                        Region <span class="text-danger">*</span>
                    </label>
                    <select class="form-select"
                            id="facility_region"
                            name="facility_region"
                            required>
                        <option value="">Select Region</option>
                    </select>
                    <div class="form-text">Tanzania Mainland &amp; Zanzibar regions.</div>
                </div>

                <!-- Hospital / Facility -->
                <div class="mb-0">
                    <label for="facility_name" class="form-label fw-semibold">
                        Hospital / Facility <span class="text-danger">*</span>
                    </label>
                    <select class="form-select"
                            id="facility_name"
                            name="facility_name"
                            required
                            disabled>
                        <option value="">Select region first</option>
                    </select>
                    <div class="form-text">
                        Regional hospitals appear based on the region you choose.
                        {{-- Not sure which hospital? Choose your ward's nearest option. --}}
                    </div>
                </div>
                <!-- Hidden field — the controller reads facility_name -->
            </div>

            <!-- Help tip — hidden phone, visible md+ -->
            <div class="col-12 col-md-6 col-lg-8 d-none d-md-flex align-items-center">
                <div class="p-4 rounded w-100" style="background:#f0f9f5; border:1px solid #dde9e3;">
                    <h6 class="mb-2" style="color:#016a4e;"><i class="fas fa-lightbulb me-2"></i>Finding a Facility</h6>
                    <p class="mb-2 small" style="color:#1e4a3b;">
                        First <strong>select your region</strong>, then choose the regional
                        hospital closest to your home or ward. A <strong>queue number</strong> is
                        generated automatically once you submit this form.
                    </p>
                    <p class="mb-0 small" style="color:#1e4a3b;">
                        Track your appointment status any time on the
                        <i class="fas fa-calendar-alt me-1"></i><strong>My Appointments</strong> page.
                    </p>
                </div>
            </div>
        </div>

        <!-- Actions row -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3"
             style="border-top:1px solid #e2ede7;">
            <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-times me-2"></i>Cancel
            </a>
            <button type="submit" class="btn btn-primary rounded-pill px-5">
                <i class="fas fa-calendar-check me-2"></i>Book Appointment
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Endpoints ─────────────────────────────────────────────────────────
    const REGIONS_URL  = "{{ route('facilities.regions') }}";
    const SEARCH_URL   = "{{ route('facilities.search') }}";
    const regionSelect = document.getElementById('facility_region');
    const facilitySelect = document.getElementById('facility_name');

    // ── Populate regions on page load ───────────────────────────────────
    fetch(REGIONS_URL)
        .then(r => r.json())
        .then(regions => {
            regions.forEach(r => {
                const opt = document.createElement('option');
                opt.value = r;
                opt.textContent = r;
                regionSelect.appendChild(opt);
            });
        })
        .catch(() => {});  // silently ignore API failure

    // ── When a region is chosen → filter hospitals into facility select ─
    regionSelect.addEventListener('change', function () {
        const region = this.value.trim();
        // Reset the facility dropdown
        facilitySelect.innerHTML = '<option value="">Loading…</option>';
        facilitySelect.disabled = region === '';

        if (!region) {
            facilitySelect.innerHTML = '<option value="">Select region first</option>';
            return;
        }

        const params = new URLSearchParams({ region, per_page: 200 });

        fetch(SEARCH_URL + '?' + params.toString())
            .then(r => r.json())
            .then(json => {
                const facilities = json.data || [];
                facilitySelect.innerHTML = '<option value="">Choose a facility…</option>';

                if (facilities.length === 0) {
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = 'No facilities registered in this region yet.';
                    opt.disabled = true;
                    facilitySelect.appendChild(opt);
                    return;
                }

                facilities.forEach(f => {
                    const opt = document.createElement('option');
                    opt.value = f.name;
                    // Show type hint in parentheses: e.g. "Bugando MC (Regional Referral)"
                    const typeLabel = f.type
                        .replace('_', ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());
                    opt.textContent = f.name + '  (' + typeLabel + ')';
                    facilitySelect.appendChild(opt);
                });
            })
            .catch(() => {
                facilitySelect.innerHTML = '<option value="">Error loading facilities</option>';
            });
    });
});
</script>
@endsection
