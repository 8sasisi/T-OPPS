<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
       href="{{ route('staff.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('staff.dashboard') }}#appointmentsSection">
        <i class="fas fa-calendar-check"></i> Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('staff.dashboard') }}#patientsSection">
        <i class="fas fa-users"></i> Patients
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('staff.dashboard') }}#preRegSection">
        <i class="fas fa-file-medical"></i> Medical Records
    </a>
</li>