<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('receptionist.dashboard') ? 'active' : '' }}" href="{{ route('receptionist.dashboard') }}">
        <i class="fas fa-gauge-high"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <button
        class="sidebar-nav-toggle {{ request()->routeIs('receptionist.appointments') ? 'active' : '' }}"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#receptionistAppointmentMenu"
        aria-expanded="{{ request()->routeIs('receptionist.appointments') ? 'true' : 'false' }}"
        aria-controls="receptionistAppointmentMenu"
    >
        <span><i class="fas fa-calendar-check"></i> Appointments</span>
        <i class="fas fa-chevron-down sidebar-submenu-icon"></i>
    </button>
    <div class="collapse {{ request()->routeIs('receptionist.appointments') ? 'show' : '' }}" id="receptionistAppointmentMenu">
        <div class="sidebar-submenu">
            <a class="sidebar-submenu-link {{ request('status') === 'pending' ? 'active' : '' }}" href="{{ route('receptionist.appointments', ['status' => 'pending']) }}">
                Pending
            </a>
            <a class="sidebar-submenu-link {{ request('status') === 'accepted' ? 'active' : '' }}" href="{{ route('receptionist.appointments', ['status' => 'accepted']) }}">
                Accepted
            </a>
            <a class="sidebar-submenu-link {{ request('status') === 'completed' ? 'active' : '' }}" href="{{ route('receptionist.appointments', ['status' => 'completed']) }}">
                Completed
            </a>
            <a class="sidebar-submenu-link {{ request('status') === 'cancelled' ? 'active' : '' }}" href="{{ route('receptionist.appointments', ['status' => 'cancelled']) }}">
                Cancelled
            </a>
            <a class="sidebar-submenu-link {{ request('status', 'all') === 'all' ? 'active' : '' }}" href="{{ route('receptionist.appointments', ['status' => 'all']) }}">
                All
            </a>
        </div>
    </div>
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
    <a class="nav-link {{ request()->routeIs('receptionist.health-education.*') ? 'active' : '' }}" href="{{ route('receptionist.health-education.index') }}">
        <i class="fas fa-book-medical"></i> Health Education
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
<li class="nav-item px-2 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important; margin-top: auto;">
    <div class="small fw-bold" style="color:#ffcd3c;">
        <i class="fas fa-shield-halved me-1"></i>AES-256 | TLS 1.3
    </div>
</li>
