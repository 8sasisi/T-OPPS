<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'T-OPPS') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">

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
        }

        /* Navbar Styles */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 0.8rem 1rem;
        }

        .navbar-brand-custom {
            font-weight: 700;
            font-size: 1.3rem;
            color: #016a4e !important;
        }

        .navbar-brand-custom i {
            color: #016a4e;
            margin-right: 8px;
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
            color: white;
        }

        /* Sidebar Styles */
        .sidebar {
            min-height: calc(100vh - 65px);
            background: white;
            border-right: 1px solid #e2ede7;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.02);
        }

        .sidebar .nav-link {
            color: #2c4a3e;
            padding: 0.8rem 1rem;
            margin: 0.2rem 0;
            border-radius: 0.8rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background: #eef4f0;
            color: #016a4e;
        }

        .sidebar .nav-link.active {
            background: #016a4e;
            color: white;
        }

        .sidebar .nav-link i {
            width: 24px;
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            padding: 1.5rem;
            min-height: calc(100vh - 65px);
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(1, 106, 78, 0.1);
        }

        .stat-card {
            background: linear-gradient(135deg, #016a4e, #028a66);
            color: white;
            border: none;
            border-radius: 1rem;
        }

        /* Buttons */
        .btn-primary-custom {
            background: #016a4e;
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 2rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background: #01523c;
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            border: 1.5px solid #016a4e;
            background: transparent;
            color: #016a4e;
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            font-weight: 500;
        }

        .btn-outline-custom:hover {
            background: #016a4e10;
        }

        /* Tables */
        .table-custom {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
        }

        .table-custom thead {
            background: #f8fbf9;
            color: #1e4a3b;
        }

        /* Badges */
        .badge-status {
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
            font-weight: 500;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .badge-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        /* Footer */
        .footer-custom {
            background: white;
            border-top: 1px solid #e2ede7;
            padding: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #6c8b7c;
        }

     /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                left: -300px;
                top: 65px;
                transition: left 0.3s ease, width 0.3s ease;
                z-index: 1050;
                width: 280px;
                height: calc(100vh - 65px);
                overflow-y: auto;
            }
            .sidebar.show {
                left: 0;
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
            .sidebar .nav-link {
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
            .sidebar.show {
                left: 0;
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
            <!-- Sidebar Toggle (Mobile) -->
            <button class="btn d-lg-none me-2" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Brand -->
            <a class="navbar-brand navbar-brand-custom" href="{{ route('patient.dashboard') }}">
                <i class="fas fa-hospital-user"></i> T-OPPS
            </a>

            <!-- User Dropdown -->
            <div class="dropdown">
                <button class="btn user-dropdown-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user me-2"></i> My Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-bell me-2"></i> Notifications
                            <span class="badge bg-danger rounded-pill ms-2">3</span>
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

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        @role('admin')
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
                                <a class="nav-link" href="#">
                                    <i class="fas fa-chart-line"></i> Reports
                                </a>
                            </li>
                        @endrole

                        @role('staff')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" 
                                   href="{{ route('staff.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-calendar-check"></i> Appointments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-users"></i> Patients
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fas fa-file-medical"></i> Medical Records
                                </a>
                            </li>
                        @endrole

                        @role('patient')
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
                        @endrole

                        <li class="nav-item mt-3">
                            <a class="nav-link text-muted" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-cog"></i> Account Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-0 main-content">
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

    <!-- Mobile bottom nav -->
    <nav class="mobile-bottom-nav d-lg-none d-print-none border-top" id="mobileBottomNav">
        <div class="d-flex justify-content-around p-2">
            <a href="#" class="mobile-nav-link text-center py-2 flex-fill text-muted" data-route="dashboard">
                <i class="fas fa-tachometer-alt d-block mb-1"></i><small class="d-block">Dashboard</small>
            </a>
            <a href="#" class="mobile-nav-link text-center py-2 flex-fill text-muted" data-route="records">
                <i class="fas fa-file-medical d-block mb-1"></i><small class="d-block">Records</small>
            </a>
            <a href="#" class="mobile-nav-link text-center py-2 flex-fill text-muted" data-route="appointments">
                <i class="fas fa-calendar-check d-block mb-1"></i><small class="d-block">Appointments</small>
            </a>
        </div>
    </nav>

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
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').style.display = 
                document.querySelector('.sidebar').classList.contains('show') ? 'block' : 'none';
        });

        // Close sidebar when clicking outside
        document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.remove('show');
            this.style.display = 'none';
        });

        // Mobile bottom nav
        function updateMobileNav() {
            const path = window.location.pathname;
            const nav = document.getElementById('mobileBottomNav');
            if (!nav) return;
            
            const isDashboard = path.includes('dashboard') || path.endsWith('/');
            const isSmallScreen = window.innerWidth < 992;
            
            nav.style.display = isSmallScreen ? 'block' : 'none';
            
            // Add padding-bottom to body when mobile nav is shown
            document.body.style.paddingBottom = isSmallScreen ? '60px' : '0';
        }

        // Initialize
        updateMobileNav();
        window.addEventListener('resize', updateMobileNav);
        window.addEventListener('popstate', updateMobileNav);

        // Touch-friendly enhancements
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('touchstart', function() {
                document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>