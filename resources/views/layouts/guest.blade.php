<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'T-OPPS') }} @yield('title', 'Login')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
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
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 50%, #a5d6a7 100%);
            color: #1a2e28;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Auth Container */
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            min-height: calc(100vh - 60px);
        }

        /* Background Pattern */
        .auth-bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(1, 106, 78, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(1, 106, 78, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(2, 138, 102, 0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Floating Medical Icons */
        .floating-icon {
            position: absolute;
            opacity: 0.04;
            font-size: 12rem;
            pointer-events: none;
            z-index: 0;
            animation: floatIcon 25s ease-in-out infinite;
        }

        .floating-icon:nth-child(2) {
            top: 5%;
            right: 3%;
            animation-delay: -8s;
            font-size: 10rem;
        }

        .floating-icon:nth-child(3) {
            bottom: 5%;
            left: 3%;
            animation-delay: -15s;
            font-size: 8rem;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(3deg); }
            50% { transform: translateY(-5px) rotate(-2deg); }
            75% { transform: translateY(-10px) rotate(1deg); }
        }

        /* Auth Card - Two Column Layout */
        .auth-card {
            background: white;
            border-radius: 1.25rem;
            box-shadow: 
                0 20px 60px rgba(1, 106, 78, 0.1),
                0 8px 24px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 860px;
            overflow: hidden;
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: row;
            animation: cardEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes cardEntrance {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Left Panel - Branding */
        .auth-card-brand {
            background: linear-gradient(135deg, #016a4e 0%, #028a66 50%, #03b085 100%);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            min-width: 340px;
            flex-shrink: 0;
        }

        .auth-card-brand::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 60%);
            animation: shimmer 4s ease-in-out infinite;
        }

        .auth-card-brand::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        @keyframes shimmer {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }

        .brand-icon-large {
            font-size: 3.5rem;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .brand-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
            letter-spacing: -0.025em;
        }

        .brand-subtitle {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.85);
            position: relative;
            z-index: 1;
            line-height: 1.6;
            max-width: 260px;
        }

        .brand-features {
            list-style: none;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
        }

        .brand-features li i {
            width: 20px;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Right Panel - Form */
        .auth-card-form {
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .auth-card-header {
            text-align: left;
            margin-bottom: 2rem;
        }

        .auth-card-header h1 {
            color: #1a2e28;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }

        .auth-card-header p {
            color: #6c8b7c;
            font-size: 0.9rem;
        }

        /* Form Section */
        .auth-form-section {
            margin-bottom: 1.75rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label-custom {
            display: block;
            margin-bottom: 0.45rem;
            font-weight: 600;
            color: #2c4a3e;
            font-size: 0.85rem;
            letter-spacing: 0.01em;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon-left {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c8b7c;
            font-size: 0.95rem;
            z-index: 2;
            transition: color 0.2s;
        }

        .input-icon-right {
            position: absolute;
            right: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c8b7c;
            font-size: 0.95rem;
            z-index: 2;
            cursor: pointer;
            transition: color 0.2s;
            background: none;
            border: none;
            padding: 0.2rem;
        }

        .input-icon-right:hover {
            color: #016a4e;
        }

        .input-icon-right:focus {
            outline: 2px solid #016a4e;
            outline-offset: 1px;
            border-radius: 3px;
        }

        .form-control-custom {
            width: 100%;
            padding: 0.7rem 1rem 0.7rem 2.75rem;
            border: 2px solid #e2ede7;
            border-radius: 0.6rem;
            font-size: 0.92rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.25s ease;
            background: #fafbfa;
            color: #1a2e28;
            position: relative;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #016a4e;
            background: white;
            box-shadow: 0 0 0 3px rgba(1, 106, 78, 0.1);
        }

        .form-control-custom:hover:not(:focus) {
            border-color: #b8d4cb;
        }

        .form-control-custom::placeholder {
            color: #9ab3a7;
        }

        .form-control-custom.is-invalid {
            border-color: #dc3545;
            background: #fff8f8;
        }

        .form-control-custom.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .input-icon-left.has-icon ~ .form-control-custom {
            padding-left: 2.75rem;
        }

        .form-control-custom.has-icon-right {
            padding-right: 2.75rem;
        }

        /* Password Toggle */
        .password-toggle-btn {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #8dada3;
            cursor: pointer;
            padding: 0.3rem;
            font-size: 0.9rem;
            transition: color 0.2s, transform 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .password-toggle-btn:hover {
            color: #016a4e;
            transform: translateY(-50%) scale(1.1);
        }

        .password-toggle-btn:focus {
            outline: 2px solid #016a4e;
            outline-offset: 1px;
        }

        /* Remember Me & Forgot Password Row */
        .form-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .remember-me-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .remember-me-group input[type="checkbox"] {
            width: 1.2rem;
            height: 1.2rem;
            accent-color: #016a4e;
            cursor: pointer;
            border-radius: 0.3rem;
            border: 2px solid #d0d9d3;
            transition: border-color 0.2s;
        }

        .remember-me-group input[type="checkbox"]:hover {
            border-color: #016a4e;
        }

        .remember-me-group input[type="checkbox"]:focus {
            box-shadow: 0 0 0 3px rgba(1, 106, 78, 0.15);
        }

        .remember-me-group label {
            font-size: 0.88rem;
            color: #2c4a3e;
            cursor: pointer;
            font-weight: 500;
            margin: 0;
        }

        .forgot-password-link {
            color: #016a4e;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            position: relative;
        }

        .forgot-password-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1.5px;
            background: #016a4e;
            transition: width 0.2s ease;
        }

        .forgot-password-link:hover {
            color: #01523c;
        }

        .forgot-password-link:hover::after {
            width: 100%;
        }

        .forgot-password-link:focus {
            outline: 2px solid #016a4e;
            outline-offset: 2px;
        }

        /* Login Button */
        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.8rem 1.5rem;
            border-radius: 0.6rem;
            font-weight: 600;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            background: linear-gradient(135deg, #016a4e 0%, #028a66 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(1, 106, 78, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover:not(:disabled) {
            background: linear-gradient(135deg, #01523c 0%, #016a4e 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(1, 106, 78, 0.4);
        }

        .btn-login:hover:not(:disabled)::before {
            left: 100%;
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(1, 106, 78, 0.3);
        }

        .btn-login:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(1, 106, 78, 0.3);
        }

        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-login .spinner {
            display: none;
            width: 1.1rem;
            height: 1.1rem;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        .btn-login.loading .spinner {
            display: inline-block;
        }

        .btn-login.loading .btn-text {
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2ede7;
        }

        .auth-divider span {
            padding: 0 1rem;
            color: #9ab3a7;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Sign Up Link */
        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.88rem;
            color: #6c8b7c;
        }

        .signup-link a {
            color: #016a4e;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
            position: relative;
        }

        .signup-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1.5px;
            background: #016a4e;
            transition: width 0.2s ease;
        }

        .signup-link a:hover {
            color: #01523c;
        }

        .signup-link a:hover::after {
            width: 100%;
        }

        /* Alerts */
        .alert-custom {
            padding: 0.85rem 1rem;
            border-radius: 0.6rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            border: none;
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .alert-custom-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 3px solid #28a745;
        }

        .alert-custom-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 3px solid #dc3545;
        }

        .alert-custom-icon {
            font-size: 1rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }

        /* Error Messages */
        .text-danger-custom {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-card {
                flex-direction: column;
                max-width: 460px;
            }

            .auth-card-brand {
                min-width: unset;
                padding: 2rem 1.5rem;
            }

            .brand-features {
                display: none;
            }

            .brand-subtitle {
                max-width: unset;
            }

            .auth-card-form {
                padding: 2rem 1.5rem;
            }

            .floating-icon {
                font-size: 6rem;
            }
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 1rem;
                align-items: flex-start;
                padding-top: 2rem;
                min-height: 100vh;
            }

            .auth-card {
                border-radius: 1rem;
            }

            .auth-card-brand {
                padding: 1.5rem 1.25rem;
            }

            .brand-icon-large {
                font-size: 2.5rem;
            }

            .brand-title {
                font-size: 1.35rem;
            }

            .auth-card-form {
                padding: 1.5rem 1.25rem;
            }

            .auth-card-header h1 {
                font-size: 1.25rem;
            }

            .form-options-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .floating-icon {
                font-size: 5rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }

            .floating-icon {
                display: none;
            }
        }

        /* Focus visible for accessibility */
        .btn-login:focus-visible,
        .form-control-custom:focus-visible,
        .forgot-password-link:focus-visible,
        .signup-link a:focus-visible {
            outline: 2px solid #016a4e;
            outline-offset: 2px;
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="auth-container">
        <!-- Background Pattern -->
        <div class="auth-bg-pattern"></div>
        
        <!-- Floating Medical Icons -->
        <div class="floating-icon">
            <i class="fas fa-hospital"></i>
        </div>
        <div class="floating-icon">
            <i class="fas fa-stethoscope"></i>
        </div>
        <div class="floating-icon">
            <i class="fas fa-heartbeat"></i>
        </div>

        <!-- Auth Card -->
        <div class="auth-card">
            <!-- Left: Branding Panel -->
            <div class="auth-card-brand">
                <div class="brand-icon-large">
                    <i class="fas fa-hospital-user"></i>
                </div>
                <h1 class="brand-title">{{ config('app.name', 'T-OPPS') }}</h1>
                <p class="brand-subtitle">
                    {{ __('Tanzania Online Patient Pre-Registration System') }}
                </p>
                <ul class="brand-features">
                    <li><i class="fas fa-check-circle"></i> {{ __('Quick & easy appointment booking') }}</li>
                    <li><i class="fas fa-check-circle"></i> {{ __('Manage your medical records') }}</li>
                    <li><i class="fas fa-check-circle"></i> {{ __('Secure & confidential') }}</li>
                    <li><i class="fas fa-check-circle"></i> {{ __('Real-time queue updates') }}</li>
                </ul>
            </div>

            <!-- Right: Form Panel -->
            <div class="auth-card-form">
                <div class="auth-card-header">
                    <h1>@yield('title', 'Welcome Back')</h1>
                    <p>@yield('subtitle', 'Sign in to continue to your account')</p>
                </div>

                <!-- Session Alerts -->
                @if(session('success'))
                    <div class="alert-custom alert-custom-success">
                        <i class="fas fa-check-circle alert-custom-icon"></i>
                        <div>
                            <strong>{{ __('Success!') }}</strong>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-custom alert-custom-danger">
                        <i class="fas fa-exclamation-circle alert-custom-icon"></i>
                        <div>
                            <strong>{{ __('Error!') }}</strong>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{ $slot }}

                <!-- Sign Up Footer -->
                <div class="signup-link">
                    @if(isset($footer))
                        {{ $footer }}
                    @else
                        {{ __('Don\'t have an account?') }}
                        <a href="{{ route('register') }}">{{ __('Sign up') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.togglePasswordVisibility = function (passwordId = 'password', toggleId = null) {
            const passwordInput = document.getElementById(passwordId);
            const toggleButton = toggleId ? document.getElementById(toggleId) : document.getElementById('togglePassword');

            if (!passwordInput || !toggleButton) {
                return;
            }

            const icon = toggleButton.querySelector('i');
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleButton.setAttribute('title', isHidden ? '{{ __('Hide password') }}' : '{{ __('Show password') }}');

            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
        };
    </script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('T-OPPS service worker registered.', reg))
                    .catch(err => console.warn('Service worker registration failed:', err));
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
