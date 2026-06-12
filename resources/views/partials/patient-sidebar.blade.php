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
<li class="nav-item px-2 pt-3 pb-2">
    <div class="dropdown">
        <button class="btn user-dropdown-btn dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm w-100">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                <i class="fas fa-user-cog me-2"></i>Account Settings
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</li>
