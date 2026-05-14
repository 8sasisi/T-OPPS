<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
       href="{{ route('patient.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-calendar-plus"></i> Book Appointment
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-calendar-alt"></i> My Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-file-medical"></i> Medical Records
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-syringe"></i> Vaccination History
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-chalkboard-user"></i> Health Education
    </a>
</li>