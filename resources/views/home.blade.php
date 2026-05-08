@extends('layouts.app')

@section('content')
<style>
    :root {
        --topps-green: #016a4e;
        --topps-green-dark: #01523c;
        --topps-green-hover: #017555;
        --topps-ink: #1a2e28;
        --topps-heading: #1e4a3b;
        --topps-body: #2c4a3e;
        --topps-page: #eef4f0;
        --topps-card: #ffffff;
        --topps-soft: #f8fbf9;
        --topps-soft-two: #f5fbf8;
        --topps-hero-start: #f0f9f5;
        --topps-hero-end: #e2f0ea;
        --topps-line: #e2ede7;
        --topps-line-strong: #d4e7df;
        --topps-success: #c8f0e3;
        --topps-highlight: #fed700;
    }

    @keyframes toppsFadeUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes toppsFloat {
        0% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0);
        }
    }

    .topps-landing {
        margin-top: -1.5rem;
        background: var(--topps-page);
        color: var(--topps-ink);
        overflow-x: hidden;
    }

    .topps-animate-up {
        animation: toppsFadeUp .8s ease both;
    }

    .topps-delay-1 {
        animation-delay: .1s;
    }

    .topps-delay-2 {
        animation-delay: .2s;
    }

    .topps-delay-3 {
        animation-delay: .3s;
    }

    .topps-delay-4 {
        animation-delay: .4s;
    }

    .topps-section {
        max-width: 1300px;
        margin: 0 auto;
        padding: 5rem 1rem;
    }

    .topps-hero {
        background: linear-gradient(125deg, #f0f9f5 0%, #e2f0ea 100%);
        padding: 4.5rem 1rem;
    }

    .topps-hero-grid {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 1.12fr) minmax(280px, .88fr);
        gap: 3rem;
        align-items: center;
    }

    .topps-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: 1.5rem;
        padding: .45rem 1rem;
        border-radius: 2rem;
        background: var(--topps-success);
        color: var(--topps-green);
        font-size: .82rem;
        font-weight: 800;
    }

    .topps-hero h1 {
        max-width: 760px;
        margin-bottom: 1.2rem;
        color: var(--topps-heading);
        font-size: clamp(2.25rem, 5vw, 4.6rem);
        font-weight: 900;
        line-height: 1.16;
    }

    .topps-hero h1 span {
        color: var(--topps-green);
    }

    .topps-hero p {
        max-width: 610px;
        color: var(--topps-body);
        font-size: 1.08rem;
        line-height: 1.75;
    }

    .topps-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 1.2rem;
        margin: 2rem 0;
    }

    .topps-stat {
        min-width: 140px;
        text-align: center;
    }

    .topps-stat-number {
        color: var(--topps-green);
        font-size: 2rem;
        font-weight: 900;
        line-height: 1;
    }

    .topps-stat span {
        color: var(--topps-body);
        font-weight: 700;
    }

    .topps-cta-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .btn-topps-primary {
        --bs-btn-bg: #016a4e;
        --bs-btn-border-color: #016a4e;
        --bs-btn-color: #ffffff;
        --bs-btn-hover-bg: #01523c;
        --bs-btn-hover-border-color: #01523c;
        --bs-btn-hover-color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        border-radius: 2rem;
        padding: 1rem 1.6rem;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(1, 106, 78, 0.3);
    }

    .btn-topps-outline {
        --bs-btn-color: #016a4e;
        --bs-btn-border-color: #016a4e;
        --bs-btn-hover-bg: #016a4e;
        --bs-btn-hover-border-color: #016a4e;
        --bs-btn-hover-color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        border-width: 2px;
        border-radius: 2rem;
        padding: 1rem 1.6rem;
        font-weight: 800;
    }

    .topps-hero-image {
        text-align: center;
        animation: toppsFloat 4s ease-in-out infinite;
    }

    .topps-hero-symbol {
        width: min(320px, 80vw);
        height: min(320px, 80vw);
        display: grid;
        place-items: center;
        margin: 0 auto;
        border: 1px solid var(--topps-line);
        border-radius: 50%;
        background: var(--topps-success);
        color: var(--topps-green);
        box-shadow: 0 25px 35px -12px rgba(1, 106, 78, 0.2);
    }

    .topps-hero-symbol svg {
        width: 48%;
        height: 48%;
        stroke: currentColor;
        stroke-width: 1.4;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .topps-section-title {
        max-width: 840px;
        margin: 0 auto 3rem;
        color: var(--topps-heading);
        font-size: clamp(2rem, 3.5vw, 3rem);
        font-weight: 900;
        line-height: 1.14;
        text-align: center;
    }

    .topps-features-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .topps-feature-card {
        height: 100%;
        border: 1px solid var(--topps-line);
        border-radius: 1.5rem;
        background: var(--topps-card);
        padding: 2rem;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .topps-feature-card:hover {
        border-color: var(--topps-line-strong);
        box-shadow: 0 25px 35px -12px rgba(1, 106, 78, 0.2);
        transform: translateY(-8px);
    }

    .topps-feature-icon {
        width: 70px;
        height: 70px;
        display: grid;
        place-items: center;
        margin: 0 auto 1.5rem;
        border-radius: 1.5rem;
        background: var(--topps-success);
        color: var(--topps-green);
    }

    .topps-feature-icon svg,
    .topps-lock-icon svg {
        width: 34px;
        height: 34px;
        stroke: currentColor;
        stroke-width: 1.8;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .topps-feature-card h3,
    .topps-step h3 {
        color: var(--topps-heading);
        font-size: 1.25rem;
        font-weight: 900;
        margin-bottom: .8rem;
    }

    .topps-feature-card p,
    .topps-step p,
    .topps-testimonial p,
    .topps-portal-redirect p {
        color: var(--topps-body);
        line-height: 1.7;
        margin-bottom: 0;
    }

    .topps-steps {
        max-width: 1300px;
        margin: 2rem auto;
        border-radius: 1.5rem;
        background: var(--topps-soft);
    }

    .topps-steps-container {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .topps-step {
        padding: 1.5rem;
        text-align: center;
    }

    .topps-step-number {
        width: 55px;
        height: 55px;
        display: grid;
        place-items: center;
        margin: 0 auto 1rem;
        border-radius: 2rem;
        background: var(--topps-green);
        color: #ffffff;
        font-size: 1.4rem;
        font-weight: 900;
    }

    .topps-security-banner {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        border-radius: 1.5rem;
        background: linear-gradient(95deg, #0b2f25, #015c46);
        color: #ffffff;
        padding: 2.5rem;
    }

    .topps-security-text {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .topps-lock-icon {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border: 1px solid #cfe3da;
        border-radius: 1.5rem;
        color: #ffffff;
        flex: 0 0 54px;
    }

    .topps-security-banner strong,
    .topps-security-banner span {
        color: #ffffff;
    }

    .topps-security-banner small {
        color: rgba(255, 255, 255, .85);
    }

    .topps-testimonial {
        border-radius: 1.5rem;
        background: var(--topps-soft-two);
        padding: 2rem;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .topps-quote-mark {
        color: var(--topps-green);
        font-size: 2rem;
        line-height: 1;
        opacity: .85;
        margin-bottom: 1rem;
    }

    .topps-quote {
        max-width: 760px;
        margin: 0 auto;
        font-size: 1.15rem;
        font-style: italic;
    }

    .topps-portal-redirect {
        padding: 2rem 1rem 4rem;
        text-align: center;
        background: var(--topps-page);
    }

    .topps-portal-redirect h2 {
        color: var(--topps-heading);
        font-weight: 900;
        margin-bottom: 1rem;
    }

    .topps-portal-redirect p {
        margin-top: 1rem;
    }

    @media (max-width: 991.98px) {
        .topps-hero-grid,
        .topps-features-grid,
        .topps-steps-container {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .topps-hero {
            text-align: center;
        }

        .topps-hero-grid,
        .topps-features-grid,
        .topps-steps-container {
            grid-template-columns: 1fr;
        }

        .topps-hero-stats,
        .topps-cta-buttons {
            justify-content: center;
        }

        .topps-section {
            padding: 3.5rem 1rem;
        }

        .topps-security-text {
            align-items: flex-start;
        }
    }
</style>

<div class="topps-landing">
    <section class="topps-hero">
        <div class="topps-hero-grid">
            <div class="topps-animate-up">
                <div class="topps-hero-badge">
                    <span>TZ</span>
                    <span>Ministry of Health Tanzania</span>
                </div>
                <h1>Pre-Register Online.<br>Skip the Queue. <span>Get Care Faster.</span></h1>
                <p>
                    Reduce waiting time by submitting your registration details remotely and requesting appointment support at healthcare facilities across Tanzania.
                </p>
                <div class="topps-hero-stats">
                    <div class="topps-stat">
                        <div class="topps-stat-number">24/7</div>
                        <span>Patient access</span>
                    </div>
                    <div class="topps-stat">
                        <div class="topps-stat-number">2</div>
                        <span>Languages</span>
                    </div>
                    <div class="topps-stat">
                        <div class="topps-stat-number">3</div>
                        <span>User roles</span>
                    </div>
                </div>
                <div class="topps-cta-buttons">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-topps-primary">Start Pre-Registration</a>
                        <a href="#features" class="btn btn-topps-outline">See How It Works</a>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-topps-primary">Launch Patient Portal</a>
                    @endguest
                </div>
            </div>

            <div class="topps-hero-image topps-animate-up topps-delay-2">
                <div class="topps-hero-symbol" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M6 4h12v16H6z"></path>
                        <path d="M9 8h6"></path>
                        <path d="M9 12h6"></path>
                        <path d="M12 15v3"></path>
                        <path d="M4 10h2"></path>
                        <path d="M18 10h2"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="topps-section">
        <h2 class="topps-section-title topps-animate-up topps-delay-1">Revolutionizing Healthcare Access in Tanzania</h2>
        <div class="topps-features-grid">
            <div class="topps-feature-card topps-animate-up topps-delay-1">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 3h10v18H7z"></path><path d="M10 17h4"></path></svg>
                </div>
                <h3>PWA & Mobile Ready</h3>
                <p>Progressive Web App direction for patients to pre-register anytime, anywhere.</p>
            </div>
            <div class="topps-feature-card topps-animate-up topps-delay-2">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3l7 4v5c0 5-3 8-7 9-4-1-7-4-7-9V7z"></path><path d="M9 12l2 2 4-5"></path></svg>
                </div>
                <h3>AES-256 + TLS 1.3</h3>
                <p>Security goals for stored patient information and protected data transmission.</p>
            </div>
            <div class="topps-feature-card topps-animate-up topps-delay-3">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 3v4"></path><path d="M17 3v4"></path><path d="M4 8h16"></path><path d="M5 5h14v16H5z"></path></svg>
                </div>
                <h3>Smart Appointment Booking</h3>
                <p>Service-type appointment requests help facilities plan daily capacity and reduce long queues.</p>
            </div>
            <div class="topps-feature-card topps-animate-up topps-delay-4">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 7h18s-3 0-3-7"></path><path d="M10 19a2 2 0 0 0 4 0"></path></svg>
                </div>
                <h3>SMS & Email Alerts</h3>
                <p>Automated confirmations, reminders, and status updates delivered to patients.</p>
            </div>
            <div class="topps-feature-card topps-animate-up topps-delay-1">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 5h9"></path><path d="M9 3v2c0 4-2 7-5 9"></path><path d="M15 19l3-7 3 7"></path><path d="M16 17h4"></path></svg>
                </div>
                <h3>Kiswahili & English</h3>
                <p>Multilingual patient education for health literacy, treatment guidance, and visit preparation.</p>
            </div>
            <div class="topps-feature-card topps-animate-up topps-delay-2">
                <div class="topps-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 21s7-5 7-11a7 7 0 0 0-14 0c0 6 7 11 7 11z"></path><path d="M9 10a3 3 0 1 0 6 0 3 3 0 0 0-6 0"></path></svg>
                </div>
                <h3>Geo-Fenced Access</h3>
                <p>Designed for use across Tanzania where internet access is available.</p>
            </div>
        </div>
    </section>

    <section id="howitworks" class="topps-section topps-steps">
        <h2 class="topps-section-title">Simple steps to faster healthcare</h2>
        <div class="topps-steps-container">
            <div class="topps-step">
                <div class="topps-step-number">1</div>
                <h3>Pre-Register</h3>
                <p>Fill your personal and visit details securely online before arrival.</p>
            </div>
            <div class="topps-step">
                <div class="topps-step-number">2</div>
                <h3>Get Appointment</h3>
                <p>Request a slot based on service type and facility capacity.</p>
            </div>
            <div class="topps-step">
                <div class="topps-step-number">3</div>
                <h3>Receive Updates</h3>
                <p>Get confirmations, reminders, and status updates through the system.</p>
            </div>
            <div class="topps-step">
                <div class="topps-step-number">4</div>
                <h3>Access Guidance</h3>
                <p>Read pre-visit instructions and education content through the portal.</p>
            </div>
        </div>
    </section>

    <section id="security" class="topps-section">
        <div class="topps-security-banner topps-animate-up">
            <div class="topps-security-text">
                <div class="topps-lock-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M6 10V8a6 6 0 0 1 12 0v2"></path><path d="M5 10h14v11H5z"></path><path d="M12 15v2"></path></svg>
                </div>
                <div>
                    <strong>AES-256 Encryption | TLS 1.3 Data in Transit | Role-Based Access Control</strong>
                    <small class="d-block">Security and access controls aligned with the T-OPPS project objectives.</small>
                </div>
            </div>
            <span>Tanzania Data Protection Act aligned</span>
        </div>
    </section>

    <section class="topps-section">
        <div class="topps-testimonial">
            <div class="topps-quote-mark">"</div>
            <p class="topps-quote">
                T-OPPS is designed to reduce registration congestion by allowing patients to prepare information before they arrive at a health facility.
            </p>
            <p class="mt-3">Tanzania Online Patient Pre-Registration System</p>
        </div>
    </section>

    <section class="topps-portal-redirect" id="portalRedirect">
        <h2>Ready for a seamless experience?</h2>
        @guest
            <a href="{{ route('register') }}" class="btn btn-topps-primary">Launch Patient Portal</a>
        @else
            <a href="{{ route('home') }}" class="btn btn-topps-primary">Open Patient Portal</a>
        @endguest
        <p>Access pre-registration, appointment requests, status updates, and educational content.</p>
    </section>
</div>
@endsection
