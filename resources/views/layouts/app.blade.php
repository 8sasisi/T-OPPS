<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'T-OPPS') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Avatar Styles -->
    <link rel="stylesheet" href="{{ asset('css/avatar.css') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#016a4e">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #eef4f0;
            color: #1a2e28;
            overflow-x: hidden;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #015c46, #023e30);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            padding: 0.8rem 1rem;
        }

        .navbar-brand-custom {
            font-weight: 700;
            font-size: 1.3rem;
            color: #ffffff !important;
        }

        .navbar-brand-custom i {
            color: #ffffff;
            margin-right: 8px;
        }

        #sidebarToggle {
            background: #f0f9f5 !important;
            border: 1px solid #dde9e3 !important;
            padding: 0.5rem 0.75rem !important;
            border-radius: 0.5rem !important;
            color: #016a4e !important;
            font-size: 1.3rem !important;
            display: none !important;
            transition: all 0.2s ease !important;
        }

        #sidebarToggle:hover {
            background: #01523c !important;
            color: #ffffff !important;
            border-color: #01523c !important;
        }

        #sidebarToggle:focus {
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(1, 122, 90, 0.2) !important;
        }

        @media (max-width: 992px) {
            #sidebarToggle {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
            }
        }

        .user-dropdown-btn {
            background: #f0f9f5;
            border: 1px solid #dde9e3;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            color: #1a2e28;
            font-weight: 500;
        }

        .user-dropdown-btn:hover {
            background: #016a4e;
            color: #ffffff;
        }

        .sidebar {
            position: fixed;
            top: 65px;
            left: 0;
            width: 240px;
            min-height: calc(100vh - 65px);
            background: linear-gradient(135deg, #015c46, #023e30);
            border-right: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.02);
            z-index: 1050;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            padding: 0.85rem 1rem;
            border-radius: 0.95rem;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .sidebar .nav-link.active,
        .sidebar-nav-toggle.active {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .sidebar .nav-link i {
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar-role-header {
            padding: 0 0.95rem 1.1rem;
            color: #ffffff;
            font-weight: 800;
            letter-spacing: 0;
        }

        .sidebar-role-header i {
            color: #ffffff;
            width: 1.35rem;
            text-align: center;
        }

        .sidebar-nav-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            padding: 0.85rem 1rem;
            border: 0;
            border-radius: 0.95rem;
            background: transparent;
            text-align: left;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .sidebar-nav-toggle:hover,
        .sidebar-nav-toggle:focus {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            outline: none;
        }

        .sidebar-nav-toggle span {
            display: inline-flex;
            align-items: center;
            min-width: 0;
        }

        .sidebar-nav-toggle i:first-child {
            margin-right: 0.25rem;
        }

        .sidebar-submenu-icon {
            font-size: 0.75rem;
            transition: transform 0.2s ease;
        }

        .sidebar-nav-toggle[aria-expanded="true"] .sidebar-submenu-icon {
            transform: rotate(180deg);
        }

        .sidebar-submenu {
            display: grid;
            gap: 0.25rem;
            padding: 0.35rem 0.4rem 0.55rem 2.35rem;
        }

        .sidebar-submenu-link {
            display: block;
            color: rgba(255, 255, 255, 0.82);
            border-radius: 0.65rem;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.45rem 0.65rem;
            text-decoration: none;
        }

        .sidebar-submenu-link:hover,
        .sidebar-submenu-link:focus,
        .sidebar-submenu-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .sidebar-role-name {
            overflow-wrap: anywhere;
        }

        .main-content {
            padding: 1.5rem 1.5rem 2rem;
            box-sizing: border-box;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: calc(100vh - 65px);
            min-width: 0;
            max-width: 100%;
            flex: 1 1 auto;
        }

        @media (min-width: 992px) {
            .main-content {
                margin-left: 240px;
                width: calc(100% - 240px);
                max-width: calc(100% - 240px);
            }
        }

        @media (min-width: 768px) {
            .w-md-auto {
                width: auto !important;
            }
        }

        /* Overflow guard utilities: apply these globally to reduce accidental horizontal overflow */
        .u-no-overflow {
            overflow-x: hidden !important;
            max-width: 100% !important;
        }

        .card,
        .card-custom {
            overflow: hidden;
            word-break: break-word;
            hyphens: auto;
        }

        .main-content .row {
            max-width: 100%;
            overflow-x: hidden;
        }

        .app-shell,
        .main-content > .container-fluid,
        .main-content > .topps-page {
            max-width: 100%;
            min-width: 0;
        }

        .card img,
        .card-custom img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .u-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hero-panel {
            background: linear-gradient(125deg, #f0f9f5 0%, #e2f0ea 100%);
            border: 1px solid #dde9e3;
            border-radius: 1.5rem;
            box-shadow: 0 8px 20px rgba(1, 106, 78, 0.1);
        }

        .hero-panel h1 {
            color: #1a2e28;
        }

        .hero-panel p,
        .hero-panel .text-muted {
            color: #1f4e3f;
        }

        .section-panel {
            background: #f8fbf9;
            border: 1px solid #dde9e3;
            border-radius: 1.5rem;
        }

        .stat-card {
            background: #ffffff;
            color: #1a2e28;
            border: 1px solid #e2ede7;
            border-radius: 1.5rem;
        }

        .stat-card .stat-label {
            color: #1f4e3f;
            font-weight: 600;
        }

        .stat-card .stat-value {
            color: #1a2e28;
        }

        .stat-card.highlight {
            background: #f0f9f5;
        }

        .alert-warning-custom {
            background: rgba(255, 179, 71, 0.12); /* soft tint from #ffb347 */
            color: #1a2e28;
            border: 1px solid rgba(255, 179, 71, 0.22);
            border-radius: 1rem;
            padding: 0.85rem 1rem;
        }

        .alert-warning-custom .alert-link {
            color: #01523c;
            text-decoration: underline;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(100deg, #016a4e, #028a66);
            border: none;
            color: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 8px 20px rgba(1, 106, 78, 0.3);
            transition: all 0.2s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: #01523c;
            color: #ffffff;
        }

        .btn-outline-primary {
            background: transparent;
            color: #016a4e;
            border: 2px solid #016a4e;
            border-radius: 2rem;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background: rgba(1, 106, 78, 0.08);
            color: #01523c;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background: rgba(1, 106, 78, 0.08);
            color: #01523c;
        }

        .btn-link {
            color: #016a4e;
            text-decoration: none;
        }

        .btn-link:hover,
        .btn-link:focus {
            color: #01523c;
            text-decoration: underline;
        }

        .text-primary {
            color: #016a4e !important;
        }

        .text-muted {
            color: #8faa9e !important;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .status-pill-success {
            background: #c8f0e3;
            color: #016a4e;
        }

        .status-pill-warning {
            background: #ffb347;
            color: #1a2e28;
        }

        .status-pill-info {
            background: #eef6f2;
            color: #016a4e;
        }

        .table-custom {
            background: #ffffff;
            border-radius: 1.5rem;
            overflow: hidden;
        }

        .table-custom thead {
            background: #f8fbf9;
            color: #1e4a3b;
        }

        .table-custom th,
        .table-custom td {
            border-color: #e2ede7;
        }

        .badge-status {
            background: #eef6f2;
            color: #016a4e;
            border: 1px solid #d4e7df;
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
            font-weight: 500;
        }

        /* Footer */
        .footer-custom {
            background: white;
            border-top: 1px solid #e2ede7;
            padding: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #1e4a3b;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(1, 106, 78, 0.15);
            z-index: 1040;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }

     /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                position: fixed !important;
                left: -100% !important;
                top: 65px !important;
                transition: left 0.3s ease, width 0.3s ease !important;
                z-index: 1050 !important;
                width: 280px !important;
                height: calc(100vh - 65px) !important;
                overflow-y: auto !important;
                background: linear-gradient(135deg, #015c46, #023e30) !important;
                display: block !important;
                border-right: 1px solid rgba(255, 255, 255, 0.12) !important;
            }
            .sidebar.show {
                left: 0 !important;
                display: block !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 1rem;
                width: 100% !important;
            }
            .container-fluid > .row {
                margin-right: 0;
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .navbar-custom {
                padding: 0.6rem 1rem;
            }
            .navbar-brand-custom {
                font-size: 1.2rem;
            }
            .main-content {
                padding: 0.75rem;
                padding-bottom: 5rem;
            }
            .sidebar {
                width: 260px;
                top: 60px;
            }
            .card-custom {
                margin-bottom: 1rem;
            }
            .table-responsive {
                border-radius: 0.8rem;
                overflow: hidden;
            }
            .stat-card {
                margin-bottom: 0.75rem;
            }
            .badge-status {
                font-size: 0.7rem;
                padding: 0.3rem 0.6rem;
            }
        }

        @media (max-width: 576px) {
            .navbar-collapse {
                background: white;
                border-radius: 0.8rem;
                padding: 1rem;
                margin-top: 0.5rem;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            }
            .sidebar .nav-link,
            .sidebar-nav-toggle {
                padding: 0.7rem 1rem;
                font-size: 0.9rem;
            }
            .sidebar .nav-link i {
                width: 20px;
                margin-right: 8px;
            }
            .footer-custom {
                padding: 0.75rem;
                font-size: 0.7rem;
            }
            .footer-custom .row {
                flex-direction: column;
                text-align: center;
            }
            .btn-primary-custom,
            .btn-outline-custom {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
                width: 100%;
            }
        }

        /* Extra small devices */
        @media (max-width: 400px) {
            .hero-content h1 {
                font-size: 1.6rem !important;
            }
            .main-content {
                padding: 0.5rem;
            }
            .card-custom {
                padding: 0.75rem !important;
            }
        }

        /* Widget responsiveness improvements */
        @media (max-width: 992px) {
            .stat-card { padding: 0.75rem; }
            .stat-card .stat-value { font-size: 1.5rem; }
            .stat-card .stat-label { font-size: 0.9rem; }
            .card-custom { padding: 1rem; }
        }

        @media (max-width: 768px) {
            .d-grid.gap-2.d-md-flex .btn, 
            .d-grid .btn { 
                width: 100% !important; 
            }

            .card-custom {
                background: #ffffff;
                border: 1px solid #e2ede7;
                border-radius: 1.5rem;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
                transition: transform 0.2s, box-shadow 0.2s;
                padding: 1rem;
            }

            .card-custom:hover {
                transform: translateY(-3px);
                box-shadow: 0 25px 35px -12px rgba(1, 106, 78, 0.2);
            }

            .table-custom thead { 
                display: none; 
            }

            .table-custom tbody tr { 
                display: block; 
                border-bottom: 1px solid #e2ede7; 
                padding: 0.75rem 0; 
            }

            .table-custom tbody td { 
                display: flex; 
                justify-content: space-between; 
                padding: 0.25rem 0; 
            }
        }

        @media (max-width: 576px) {
            .stat-card .stat-value { font-size: 1.2rem; }
            .stat-card .stat-label { font-size: 0.85rem; }
            .mobile-bottom-nav { display: block; }
            .main-content { padding-bottom: 6rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $role = $authUser?->role;
        $roleLabel = match ($role) {
            'admin' => 'Admin',
            'receptionist' => 'Receptionist',
            'staff' => 'Staff',
            'patient' => 'Patient',
            default => 'Dashboard',
        };

        $roleIcon = match ($role) {
            'admin' => 'fa-user-shield',
            'receptionist', 'staff' => 'fa-user-nurse',
            'patient' => 'fa-hospital-user',
            default => 'fa-gauge-high',
        };
    @endphp

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
            <!-- Sidebar Toggle (Mobile) -->
            <button class="btn d-lg-none me-2" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Brand -->
            <a class="navbar-brand navbar-brand-custom" href="{{ route('dashboard') }}">
                <i class="fas fa-hospital-user"></i> T-OPPS
            </a>

            <!-- User Dropdown with Avatar -->
            <div class="dropdown ms-auto">
               <button class="btn dropdown-toggle p-0 border-0" type="button" data-bs-toggle="dropdown" style="background: none;" title="{{ Auth::user()->name }}" data-bs-placement="bottom" role="tooltip">
                    <x-avatar size="md" />
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-cog me-2"></i> Account Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-0">
        <div class="row g-0 app-shell">
            <!-- Sidebar -->
            <nav class="d-lg-block sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        @auth
                            <li class="nav-item sidebar-role-header">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas {{ $roleIcon }}"></i>
                                    <span class="sidebar-role-name">{{ $roleLabel }}</span>
                                </div>
                            </li>

                            @if($role === 'admin')
                                @include('partials.admin-sidebar')
                            @elseif(in_array($role, ['receptionist', 'staff']))
                                @include('partials.receptionist-sidebar')
                            @elseif($role === 'patient')
                                @include('partials.patient-sidebar')
                            @endif
                        @endauth

                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="px-0 main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

    @auth
        @if($role === 'patient')
            <!-- Mobile bottom nav for patient -->
            <nav class="mobile-bottom-nav d-lg-none d-print-none border-top" id="mobileBottomNav">
                <div class="d-flex justify-content-around p-2">
                    <a href="{{ route('patient.dashboard') }}" class="mobile-nav-link text-center py-2 flex-fill {{ request()->routeIs('patient.dashboard') ? 'text-primary' : 'text-muted' }}">
                        <i class="fas fa-tachometer-alt d-block mb-1"></i><small class="d-block">Dashboard</small>
                    </a>
                    <a href="{{ route('patient.records.index') }}" class="mobile-nav-link text-center py-2 flex-fill {{ request()->routeIs('patient.records.*') ? 'text-primary' : 'text-muted' }}">
                        <i class="fas fa-file-medical d-block mb-1"></i><small class="d-block">Records</small>
                    </a>
                    <a href="{{ route('patient.appointments.index') }}" class="mobile-nav-link text-center py-2 flex-fill {{ request()->routeIs('patient.appointments.*') ? 'text-primary' : 'text-muted' }}">
                        <i class="fas fa-calendar-check d-block mb-1"></i><small class="d-block">Appointments</small>
                    </a>
                </div>
            </nav>
        @endif
    @endauth

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <i class="fas fa-shield-alt me-1"></i> AES-256 Encrypted | TLS 1.3 Secure
                    <span class="mx-2">•</span>
                    © {{ date('Y') }} Tanzania Online Patient Pre-Registration System (T-OPPS)
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('T-OPPS service worker registered.', reg))
                    .catch(err => console.warn('Service worker registration failed:', err));
            });
        }

        window.addEventListener('pageshow', function(event) {
            if (event.persisted || window.performance && window.performance.getEntriesByType) {
                const navEntries = window.performance.getEntriesByType('navigation');
                if (event.persisted || (navEntries.length && navEntries[0].type === 'back_forward')) {
                    window.location.reload();
                }
            }
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.querySelector('.sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            if (sidebarToggle && sidebar && sidebarOverlay) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    sidebarOverlay.classList.toggle('show');
                });

                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });

                // Close sidebar when a nav link is clicked
                document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('show');
                        sidebarOverlay.classList.remove('show');
                    });
                });
            }

            function updateMobileNav() {
                const nav = document.getElementById('mobileBottomNav');
                if (!nav) return;

                const isSmallScreen = window.innerWidth < 992;
                nav.style.display = isSmallScreen ? 'block' : 'none';
                document.body.style.paddingBottom = isSmallScreen ? '60px' : '0';
            }

            updateMobileNav();
            window.addEventListener('resize', updateMobileNav);
            window.addEventListener('popstate', updateMobileNav);

            // Initialize Bootstrap Tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    <!-- Session Manager - Ensures session stability across browser refresh -->
    <script src="{{ asset('js/session-manager.js') }}" defer></script>

    @stack('scripts')
</body>
</html>
