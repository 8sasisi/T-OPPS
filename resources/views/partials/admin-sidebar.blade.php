<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-users"></i> Manage Users
    </a>
</li>
<li class="nav-item">
    <a class="nav-link" href="#">
        <i class="fas fa-building"></i> Facilities
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="#">
        <i class="fas fa-chart-line"></i> Reports
    </a>
</li>
<li class="nav-item px-2 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important; margin-top: auto;">
    <div class="small fw-bold" style="color:#ffcd3c;">
        <i class="fas fa-shield-halved me-1"></i>AES-256 | TLS 1.3
    </div>
</li>

