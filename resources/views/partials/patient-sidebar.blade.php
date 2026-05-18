<li class="nav-item debug-marker">
    <span class="badge bg-danger text-white mb-2 d-inline-block">DEBUG: patient-sidebar included</span>
</li>

<!-- debug marker above: remove after verification -->

<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
       href="{{ route('patient.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.appointments.create') ? 'active' : '' }}"
       href="{{ route('patient.appointments.create') }}">
        <i class="fas fa-calendar-plus"></i> Book Appointment
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.appointments.index') ? 'active' : '' }}"
       href="{{ route('patient.appointments.index') }}">
        <i class="fas fa-calendar-alt"></i> My Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.medical-records.*') ? 'active' : '' }}"
       href="{{ route('patient.medical-records.index') }}">
        <i class="fas fa-file-medical"></i> Medical Records
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.lab-results') ? 'active' : '' }}"
       href="{{ route('patient.lab-results') }}">
        <i class="fas fa-vials"></i> Laboratory Results
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.prescriptions') ? 'active' : '' }}"
       href="{{ route('patient.prescriptions') }}">
        <i class="fas fa-capsules"></i> Prescriptions
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.vaccinations.*') ? 'active' : '' }}"
       href="{{ route('patient.vaccinations.index') }}">
        <i class="fas fa-syringe"></i> Vaccination History
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.education.*') ? 'active' : '' }}"
       href="{{ route('patient.education.index') }}">
        <i class="fas fa-book-open"></i> Health Education
    </a>
</li>
