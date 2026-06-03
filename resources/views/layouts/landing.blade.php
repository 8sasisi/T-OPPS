<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>T-OPPS | Tanzania Online Patient Pre-Registration System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            background: #ffffff;
            color: #1c3a31;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); visibility: hidden; }
            2% { visibility: visible; }
            100% { opacity: 1; transform: translateY(0); visibility: visible; }
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .animate-up {
            animation: fadeUp 0.8s ease both;
            opacity: 0;
            visibility: hidden;
        }
        .feature-card,
        .step,
        .testimonial,
        .hero-content,
        .hero-image,
        .section-title,
        .security-banner {
            opacity: 0;
            visibility: hidden;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(21, 21, 21, 0.03);
            border-bottom: 1px solid #c5d3cc;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.5rem;
            color: #015c46;
            text-decoration: none;
        }
        .logo i {
            font-size: 2rem;
            background: linear-gradient(135deg, #016a4e, #0b3b2f);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .nav-links a {
            text-decoration: none;
            color: #2c4a3e;
            font-weight: 500;
            transition: 0.2s;
            margin-left: 2rem;
        }
        .nav-links a:hover { color: #016a4e; }
        .landing-nav {
            display: flex;
            align-items: center;
            margin-left: auto;
        }
        .btn-nav {
            background: #016a4e;
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
        }
        .btn-nav:hover {
            background: #01523c;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(125deg, #f0f9f5 0%, #e2f0ea 100%);
            padding: 4rem 2rem;
        }
        .hero-badge {
            background: #016a4e20;
            color: #016a4e;
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(135deg, #015c46, #1f8a6b);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 1.2rem;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: #2d5a4b;
            margin-bottom: 2rem;
        }
        .hero-stats {
            display: flex;
            gap: 2rem;
            margin: 2rem 0;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #016a4e;
        }
        .hero-image {
            animation: float 4s ease-in-out infinite;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 360px;
        }
        .hero-image i {
            width: min(320px, 100%);
            height: min(320px, 100%);
            font-size: 14rem;
            color: #016a4e;
            background: linear-gradient(145deg, #016a4e10, #c8f0e3);
            border-radius: 50%;
            padding: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Feature Cards */
        .section {
            padding: 5rem 2rem;
            max-width: 1300px;
            margin: 0 auto;
        }
        .section-title {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 3rem;
            color: #1e4a3b;
        }
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 1.8rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #e0ede6;
            text-align: center;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 35px -12px rgba(1, 106, 78, 0.2);
            border-color: #bcddce;
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: #e0f0e9;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: #016a4e;
        }

        /* Steps */
        .steps {
            background: #f8fcf9;
            border-radius: 3rem;
        }
        .step-number {
            width: 55px;
            height: 55px;
            background: #016a4e;
            color: white;
            font-size: 1.6rem;
            font-weight: 800;
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        /* Security Banner */
        .security-banner {
            background: linear-gradient(95deg, #0b2f25, #015c46);
            color: white;
            padding: 2.5rem;
            border-radius: 2rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        /* Testimonial */
        .testimonial {
            background: #f5fbf8;
            border-radius: 2rem;
            padding: 2rem;
            text-align: center;
        }

        /* Footer */
        .footer-custom {
            background: #122f26;
            color: #cfe3da;
            padding: 3rem 2rem 1.5rem;
            margin-top: 2rem;
        }
        .footer-custom a {
            color: #bcddce;
            text-decoration: none;
            display: block;
            margin: 0.5rem 0;
        }
        .copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #2a5646;
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2rem; }
            .hero { text-align: center; }
            .hero-stats { justify-content: center; }
            .nav-links a { margin-left: 1rem; }
        }

        .btn-primary-custom {
            background: #016a4e;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(1, 106, 78, 0.3);
            border: none;
        }
        .btn-primary-custom:hover {
            background: #01523c;
            transform: scale(1.02);
            color: white;
        }
.btn-outline-custom {
            border: 2px solid #016a4e;
            background: transparent;
            color: #016a4e;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-outline-custom:hover {
            background: #016a4e10;
            transform: translateY(-2px);
            color: #016a4e;
        }

        /* Mobile Navigation */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #016a4e;
            cursor: pointer;
            padding: 0.5rem;
        }

        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }
            .hero-image i {
                font-size: 12rem;
            }
        }

        @media (max-width: 768px) {
            .navbar-custom {
                padding: 0.75rem 1rem;
            }
            .landing-nav {
                display: block !important;
            }
            .nav-links {
                display: flex;
                position: fixed;
                top: 73px;
                left: 0;
                right: 0;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 1rem;
                gap: 0.5rem;
                transform: translateY(-150%);
                opacity: 0;
                transition: all 0.3s ease;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                z-index: 999;
            }
            .nav-links.active {
                transform: translateY(0);
                opacity: 1;
            }
            .nav-links a {
                margin-left: 0;
                padding: 0.75rem 1rem;
                border-radius: 0.5rem;
            }
            .mobile-menu-btn {
                display: block;
                position: absolute;
                right: 1rem;
                top: 1rem;
            }
            .hero {
                padding: 2rem 1rem;
                text-align: center;
            }
            .hero-content h1 {
                font-size: 1.8rem;
            }
            .hero-stats {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
            }
            .hero-image {
                order: -1;
                margin-bottom: 2rem;
            }
            .hero-image i {
                font-size: 8rem;
            }
            .section {
                padding: 3rem 1rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
            .feature-card {
                padding: 1.5rem;
            }
            .step {
                margin-bottom: 1.5rem;
            }
            .security-banner {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding: 2rem 1.5rem;
            }
            .footer-custom {
                padding: 2rem 1rem 1rem;
            }
            .footer-custom .row {
                flex-direction: column;
            }
            .footer-custom .col-md-3 {
                margin-bottom: 1.5rem;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 1.5rem;
            }
            .hero-content p {
                font-size: 0.95rem;
            }
            .btn-primary-custom,
            .btn-outline-custom {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .section {
                padding: 2rem 0.75rem;
            }
            .feature-card {
                padding: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>