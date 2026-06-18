@extends('layouts.app')

@section('title', 'Health Education')

@section('content')
@php
    $activeCategory = $activeCategory ?? 'all';
    $categoryLabels = $categories ?? [
        'disease' => 'Disease',
        'nutrition' => 'Nutrition',
        'maternity' => 'Maternity',
        'lifestyle' => 'Lifestyle',
    ];
@endphp

<div class="container-fluid px-4 py-3">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1"><i class="fas fa-book-open text-primary me-2"></i>Health Education</h1>
            <p class="mb-0 text-muted small">Learn about your health - condition-specific guides and treatment information</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <form method="GET" action="{{ route('patient.education.index') }}" class="mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-7 col-xl-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-color:#dde9e3;">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="search" name="q" class="form-control border-start-0" placeholder="Search by keyword, topic, or summary" value="{{ $search ?? '' }}" style="border-color:#dde9e3;">
                </div>
            </div>
            <div class="col-12 col-lg-auto">
                <input type="hidden" name="category" value="{{ $activeCategory }}">
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    Search
                </button>
            </div>
            @if(!empty($search))
                <div class="col-12">
                    <div class="small text-muted">
                        Showing results for <strong>{{ $search }}</strong>
                    </div>
                </div>
            @endif
        </div>
    </form>

    <div class="mb-4 d-flex flex-wrap gap-2" role="group" aria-label="Category filter">
        <a href="{{ route('patient.education.index', ['category' => 'all', 'q' => $search ?? null]) }}"
           class="badge rounded-pill px-3 py-2 text-decoration-none {{ $activeCategory === 'all' ? 'active-cat' : '' }}"
           style="{{ $activeCategory === 'all' ? 'background:#016a4e; color:white; border:none;' : 'background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3;' }} font-size:0.85rem; cursor:pointer;">
            All Topics
        </a>
        @foreach($categoryLabels as $key => $label)
            <a href="{{ route('patient.education.index', ['category' => $key, 'q' => $search ?? null]) }}"
               class="badge rounded-pill px-3 py-2 text-decoration-none {{ $activeCategory === $key ? 'active-cat' : '' }}"
               style="{{ $activeCategory === $key ? 'background:#016a4e; color:white; border:none;' : 'background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3;' }} font-size:0.85rem; cursor:pointer;">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if(isset($contents) && $contents->isNotEmpty())
        <div class="card mb-4 mb-lg-5" style="background: linear-gradient(135deg, #015c46, #023e30); border:none; overflow:hidden;">
            <div class="card-body p-3 p-md-5">
                <div class="row align-items-center g-3">
                    <div class="col">
                        <span class="badge rounded-pill mb-2" style="background:#fed700; color:#1a2e28; font-size:0.75rem;">
                            {{ $categoryLabels[$activeCategory] ?? 'All Topics' }}
                        </span>
                        <h4 class="mb-2 text-white">{{ $contents->first()->title }}</h4>
                        <p class="mb-0" style="color:rgba(255,255,255,0.85);">
                            {{ $contents->first()->summary ?: \Illuminate\Support\Str::limit(strip_tags($contents->first()->body), 180) }}
                        </p>
                    </div>
                    <div class="col-auto">
                        <span class="badge rounded-pill" style="background:#fed700; color:#1a2e28; font-weight:600; border:none;">
                            Published {{ optional($contents->first()->published_at)->format('M d, Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @foreach($contents as $content)
                @php
                    $modalId = 'healthEducationModal' . $content->id;
                @endphp
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="card card-custom bg-white h-100 overflow-hidden">
                        <div class="position-relative" style="min-height:180px; background:#f0f9f5; border-bottom:1px solid #dde9e3;">
                            @if($content->image_url)
                                <img src="{{ $content->image_url }}" alt="{{ $content->title }}" style="width:100%; height:180px; object-fit:cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100" style="min-height:180px;">
                                    <i class="fas fa-book-medical fa-3x" style="color:#016a4e;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">
                                {{ $content->category && isset($categoryLabels[$content->category]) ? $categoryLabels[$content->category] : 'General' }}
                            </span>
                            <h6 class="mb-1 fw-semibold">{{ $content->title }}</h6>
                            <p class="small text-muted mb-3">
                                {{ $content->summary ?: \Illuminate\Support\Str::limit(strip_tags($content->body), 120) }}
                            </p>
                            <div class="small text-muted mb-3">
                                {{ optional($content->published_at)->format('M d, Y') }}
                            </div>
                            <div class="mt-auto">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                    <i class="fas fa-arrow-right me-1"></i>Read More
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header">
                                <div>
                                    <span class="badge mb-2" style="background:#f0f9f5; color:#016a4e;">{{ $content->category && isset($categoryLabels[$content->category]) ? $categoryLabels[$content->category] : 'General' }}</span>
                                    <h5 class="modal-title fw-bold" id="{{ $modalId }}Label">{{ $content->title }}</h5>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                @if($content->image_url)
                                    <img src="{{ $content->image_url }}" alt="{{ $content->title }}" class="img-fluid rounded-4 mb-3" style="width:100%; max-height:360px; object-fit:cover;">
                                @endif
                                @if($content->summary)
                                    <div class="alert alert-light border mb-3">
                                        {{ $content->summary }}
                                    </div>
                                @endif
                                <div class="text-body">
                                    {!! $content->safe_body_html !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        @if($activeCategory !== 'all')
            <div class="section-panel p-4 p-md-5 text-center">
                <i class="fas fa-book-medical fa-2x text-primary mb-3"></i>
                <h2 class="h4 fw-bold">No content in this category yet</h2>
                <p class="text-muted mb-3">
                    There are no published articles for {{ $categoryLabels[$activeCategory] ?? 'this category' }} right now.
                </p>
                <a href="{{ route('patient.education.index', ['category' => 'all', 'q' => $search ?? null]) }}" class="btn btn-outline-primary rounded-pill">
                    <i class="fas fa-layer-group me-2"></i>View all topics
                </a>
            </div>
        @else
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
        @endif
    @endif

    <div class="mt-4 text-center">
        <span class="badge px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3;">
            <i class="fas fa-globe me-1"></i>Available in English &amp; Kiswahili (Phase 6)
        </span>
    </div>
</div>
@endsection
