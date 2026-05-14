@extends('layouts.landing')

@section('content')
 <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="logo" href="{{ url('/') }}">
            <i class="fas fa-hospital-user"></i>
            <span>T-OPPS</span>
        </a>
        <button class="mobile-menu-btn" type="button" onclick="toggleMobileMenu()" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto nav-links">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#howitworks">How It Works</a></li>
                <li class="nav-item"><a class="nav-link" href="#security">Security</a></li>
<li class="nav-item">
                        @auth
                            <a class="btn-nav" href="{{ route('dashboard') }}">Dashboard →</a>
                        @else
                            <a class="btn-nav" href="{{ route('login') }}">Patient Portal →</a>
                        @endauth
                    </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">🇹🇿 Ministry of Health Tanzania</div>
                <h1>Pre-Register Online.<br> Skip the Queue. <span style="color:#016a4e;">Get Healed Faster.</span></h1>
                <p>Reduce waiting time by up to 65% — submit your health information remotely and receive priority scheduling at partnered healthcare facilities across Tanzania.</p>
                <div class="hero-stats">
                    <div class="stat"><div class="stat-number">50+</div><div>Facilities</div></div>
                    <div class="stat"><div class="stat-number">15k+</div><div>Patients / month</div></div>
                    <div class="stat"><div class="stat-number">65%</div><div>Less waiting time</div></div>
                </div>
                <div class="cta-buttons">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary-custom"><i class="fas fa-arrow-right"></i> Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary-custom"><i class="fas fa-arrow-right"></i> Start Pre-Registration</a>
                    @endauth
                    <a href="#features" class="btn-outline-custom"><i class="fas fa-play-circle"></i> See How It Works</a>
                </div>
            </div>
<div class="col-lg-6 text-center">
    <div style="background: linear-gradient(145deg, #016a4e20, #c8f0e3); border-radius: 50%; width: 320px; height: 320px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
        <i class="fas fa-stethoscope" style="font-size: 8rem; color: #016a4e;"></i>
    </div>
</div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="section">
    <div class="container">
        <h2 class="section-title">Revolutionizing Healthcare Access in Tanzania</h2>
        <div class="row g-4 g-md-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>PWA & Mobile Ready</h3>
                    <p>Progressive Web App works offline, install on your phone — pre-register anytime, anywhere.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>AES-256 + TLS 1.3</h3>
                    <p>Bank-grade encryption for all medical records & personal data. HIPAA & Tanzania DPA compliant.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Smart Appointment Booking</h3>
                    <p>Real-time capacity, provider availability, automated scheduling — no more long queues.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h3>SMS & Email Alerts</h3>
                    <p>Automated reminders, confirmations, and health tips delivered directly to your phone.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-language"></i></div>
                    <h3>Kiswahili & English</h3>
                    <p>Full multilingual support + patient education materials in local languages.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h3>Geo-Fenced Access</h3>
                    <p>System access restricted to Tanzania ensuring national health data sovereignty.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="howitworks" class="section steps">
    <div class="container">
        <h2 class="section-title">Simple steps to faster healthcare</h2>
        <div class="row text-center">
            <div class="col-6 col-md-3">
                <div class="step">
                    <div class="step-number mx-auto">1</div>
                    <h3>Pre-Register</h3>
                    <p>Fill your personal & health details securely online before arrival.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step">
                    <div class="step-number mx-auto">2</div>
                    <h3>Get Appointment</h3>
                    <p>Receive real-time slot based on facility capacity & urgency.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step">
                    <div class="step-number mx-auto">3</div>
                    <h3>Show QR Code</h3>
                    <p>Arrive at facility, scan your code, and get prioritized service.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="step">
                    <div class="step-number mx-auto">4</div>
                    <h3>Access Records</h3>
                    <p>View labs, prescriptions, and vaccination history via secure portal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Security Banner -->
<section id="security" class="section">
    <div class="container">
        <div class="security-banner">
            <div><i class="fas fa-lock"></i> <strong>AES-256 Encryption</strong> | TLS 1.3 Data in Transit | Role-Based Access Control</div>
            <div><i class="fas fa-check-circle"></i> Tanzania Data Protection Act Compliant</div>
        </div>
    </div>
</section>

<!-- Testimonial -->
<section class="section">
    <div class="container">
        <div class="testimonial">
            <i class="fas fa-quote-left" style="font-size: 2rem; color: #046060; opacity: 0.5;"></i>
            <p class="quote mt-3">"T-OPPS reduced waiting time at our facility from 3 hours to just 45 minutes. Patients love the pre-registration convenience."</p>
            <p class="mt-3 fw-bold">— Dr. Happiness Mushi, Muhimbili National Hospital</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<div class="text-center py-5" id="portalRedirect">
    <div class="container">
        <h2 class="mb-3">Ready for a seamless experience?</h2>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-primary-custom" style="font-size: 1.2rem; padding: 1rem 2.5rem;">
                <i class="fas fa-arrow-circle-right"></i> Launch Patient Portal →
            </a>
        @else
            <a href="{{ route('register') }}" class="btn-primary-custom" style="font-size: 1.2rem; padding: 1rem 2.5rem;">
                <i class="fas fa-arrow-circle-right"></i> Launch Patient Portal →
            </a>
        @endauth
        <p class="mt-3 text-muted">Access pre-registration, medical records, appointments & educational content</p>
    </div>
</div>

<!-- Footer -->
<footer class="footer-custom">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h4>T-OPPS</h4>
                <p>Online Patient Pre-Registration System<br>Tanzania Ministry of Health</p>
            </div>
            <div class="col-md-3">
                <h4>Quick Links</h4>
                <a href="#features">Features</a>
                <a href="#howitworks">Guide</a>
                <a href="#security">Security</a>
            </div>
            <div class="col-md-3">
                <h4>Support</h4>
                <a href="#">Help Center</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
            </div>
            <div class="col-md-3">
                <h4>Contact</h4>
                <a href="#">+255 22 211 1234</a>
                <a href="#">support@topps.go.tz</a>
            </div>
        </div>
        <div class="copyright">
            © {{ date('Y') }} Tanzania Online Patient Pre-Registration System (T-OPPS) | Improving healthcare efficiency
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
    // Mobile menu toggle
    function toggleMobileMenu() {
        const navLinks = document.querySelector('.nav-links');
        const btn = document.querySelector('.mobile-menu-btn i');
        if (navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
            btn.classList.remove('fa-times');
            btn.classList.add('fa-bars');
        } else {
            navLinks.classList.add('active');
            btn.classList.remove('fa-bars');
            btn.classList.add('fa-ti-times');
        }
    }

    // Close mobile menu when clicking a link
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            const navLinks = document.querySelector('.nav-links');
            const btn = document.querySelector('.mobile-menu-btn i');
            navLinks.classList.remove('active');
            btn.classList.remove('fa-times');
            btn.classList.add('fa-bars');
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Add animation classes on page load
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.feature-card, .step, .testimonial, .hero-content, .hero-image');
        animatedElements.forEach((el, index) => {
            el.classList.add('animate-up');
            if (index < 4) {
                el.classList.add(`delay-${index + 1}`);
            }
        });
    });
</script>
@endpush