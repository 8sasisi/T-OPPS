@extends('layouts.app')

@section('title', 'Health Education')

@section('content')
<div class="container-fluid px-4 py-3">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1"><i class="fas fa-book-open text-primary me-2"></i>Health Education</h1>
            <p class="mb-0 text-muted small">Learn about your health — condition-specific guides and treatment information</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Category filter strip -->
    <div class="mb-4 d-flex flex-wrap gap-2" role="group" aria-label="Category filter">
        <button type="button" class="badge rounded-pill px-3 py-2 active-cat"
                style="background:#016a4e; color:white; border:none; font-size:0.85rem; cursor:pointer;" data-category="all">All Topics</button>
        <button type="button" class="badge rounded-pill px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3; font-size:0.85rem; cursor:pointer;" data-category="disease">Disease</button>
        <button type="button" class="badge rounded-pill px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3; font-size:0.85rem; cursor:pointer;" data-category="nutrition">Nutrition</button>
        <button type="button" class="badge rounded-pill px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3; font-size:0.85rem; cursor:pointer;" data-category="maternity">Maternity</button>
        <button type="button" class="badge rounded-pill px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3; font-size:0.85rem; cursor:pointer;" data-category="lifestyle">Lifestyle</button>
    </div>

    <!-- Featured Banner -->
    <div class="card mb-4 mb-lg-5" style="background: linear-gradient(135deg, #015c46, #023e30); border:none; overflow:hidden;">
        <div class="card-body p-3 p-md-5">
            <div class="row align-items-center g-3">
                <div class="col">
                    <span class="badge rounded-pill mb-2" style="background:#fed700; color:#1a2e28; font-size:0.75rem;">Featured</span>
                    <h4 class="mb-2 text-white">Understanding Hypertension</h4>
                    <p class="mb-0" style="color:rgba(255,255,255,0.85);">
                        Learn the causes, symptoms, prevention, and management of high blood pressure in this easy-to-read guide.
                    </p>
                </div>
                <div class="col-auto">
                    <a href="#" class="btn btn-lg rounded-pill" style="background:#fed700; color:#1a2e28; font-weight:600; border:none;">
                        <i class="fas fa-play me-2"></i>Read Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Article Grid -->
    <div class="row g-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-heartbeat fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Disease</span>
                    <h6 class="mb-1 fw-semibold">Managing Diabetes</h6>
                    <p class="small text-muted mb-3">Diet, medication, and lifestyle tips for living well with Type 2 Diabetes.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-baby fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Maternity</span>
                    <h6 class="mb-1 fw-semibold">Antenatal Care Guide</h6>
                    <p class="small text-muted mb-3">What to expect during pregnancy and how to prepare for a healthy delivery.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-seedling fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Nutrition</span>
                    <h6 class="mb-1 fw-semibold">Healthy Eating on a Budget</h6>
                    <p class="small text-muted mb-3">Simple, affordable food choices to keep your family healthy and strong.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-head-side-cough fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Disease</span>
                    <h6 class="mb-1 fw-semibold">Malaria Prevention</h6>
                    <p class="small text-muted mb-3">Protect yourself and your family with these practical malaria-prevention strategies.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-running fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Lifestyle</span>
                    <h6 class="mb-1 fw-semibold">Daily Exercise Guide</h6>
                    <p class="small text-muted mb-3">Simple, beginner-friendly exercises to improve strength, flexibility, and heart health.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-custom bg-white h-100 overflow-hidden">
                <div class="p-4 d-flex align-items-center" style="background: linear-gradient(135deg, #f0f9f5, #e2f0ea); border-bottom: 1px solid #dde9e3; min-height:100px;">
                    <i class="fas fa-spray-can fa-2x" style="color:#016a4e;"></i>
                </div>
                <div class="card-body p-3">
                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">Disease</span>
                    <h6 class="mb-1 fw-semibold">HIV Awareness &amp; Care</h6>
                    <p class="small text-muted mb-3">Understanding HIV, treatment options, and living a healthy, fulfilling life.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-arrow-right me-1"></i>Read More</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-center">
        <span class="badge px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3;">
            <i class="fas fa-globe me-1"></i>Available in English &amp; Kiswahili (Phase 6)
        </span>
    </div>
</div>
@endsection
