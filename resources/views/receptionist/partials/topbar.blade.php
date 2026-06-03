<div class="topps-topbar">
    <button type="button" class="topps-menu-btn d-lg-none" id="toppsDashboardSidebarToggle" aria-label="Open sidebar">
        <i class="fas fa-bars"></i>
    </button>
    <div class="topps-topbar-title">{{ $title }}</div>
    <div class="dropdown">
        <button class="topps-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle me-1"></i>{{ $user->name ?? Auth::user()->name }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><a class="dropdown-item" href="{{ route('receptionist.settings') }}">Settings</a></li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item" type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('toppsDashboardSidebarToggle')?.addEventListener('click', () => {
            document.querySelector('.sidebar')?.classList.toggle('show');
            document.getElementById('sidebarOverlay')?.classList.toggle('show');
        });
    });
</script>
@endpush
