<li class="nav-item px-2 pb-3">
    <div class="d-flex align-items-center gap-2 text-white fw-bold">
        <i class="fas fa-hospital-user"></i>
        <span>T-OPPS</span>
    </div>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.dashboard') ? 'active' : '' }}" href="{{ route('receptionist.dashboard') }}">
        <i class="fas fa-gauge-high"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.appointments') ? 'active' : '' }}" href="{{ route('receptionist.appointments') }}">
        <i class="fas fa-calendar-check"></i> Appointments
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.queue') ? 'active' : '' }}" href="{{ route('receptionist.queue') }}">
        <i class="fas fa-users-gear"></i> Queue Management
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.pre-registrations') ? 'active' : '' }}" href="{{ route('receptionist.pre-registrations') }}">
        <i class="fas fa-clipboard-list"></i> Pre-Registrations
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.reports') ? 'active' : '' }}" href="{{ route('receptionist.reports') }}">
        <i class="fas fa-chart-line"></i> Reports
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.settings') ? 'active' : '' }}" href="{{ route('receptionist.settings') }}">
        <i class="fas fa-gear"></i> Settings
    </a>
</li>
<li class="nav-item px-2 pt-4 mt-auto">
    <div class="small fw-bold" style="color:#ffcd3c;">
        <i class="fas fa-shield-halved me-1"></i>AES-256 | TLS 1.3
    </div>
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
