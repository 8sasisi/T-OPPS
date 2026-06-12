<div class="topps-topbar">
    <button type="button" class="topps-menu-btn d-lg-none" id="toppsDashboardSidebarToggle" aria-label="Open sidebar ">
        <i class="fas fa-bars"></i>
    </button>
    <div class="topps-topbar-title">{{ $title }}</div>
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
