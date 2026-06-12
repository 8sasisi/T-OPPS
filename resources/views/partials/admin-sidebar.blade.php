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