<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    @php
        $settings = $settings ?? null;
        $locale = app()->getLocale();

        if ($settings) {
            $WebsiteName = $locale === 'ar' 
                ? ($settings->webSiteName_Ar ?? config('app.name')) 
                : ($settings->webSiteName_En ?? config('app.name'));
        } else {
            $WebsiteName = config('app.name'); 
        }

        $favicon = $settings?->webSiteLogo 
            ? asset('storage/' . $settings->webSiteLogo) 
            : asset('dist/img/default-avatar.png');
    @endphp

    <title>{{ $instance->course->title }} - {{ $WebsiteName }}</title>
    <meta name="keywords" content="{{ $instance->course->title }}, courses, online learning">
    <meta name="description" content="{{ Str::limit(strip_tags($instance->course->description ?? ''), 160) }}">

    <!-- Open Graph / Social Meta -->
    <meta property="og:title" content="{{ $instance->course->title }} - {{ $WebsiteName }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $instance->course->image ? asset('storage/' . $instance->course->image) : $favicon }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($instance->course->description ?? ''), 160) }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $favicon }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('dist/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    @if($locale == 'ar')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="{{ asset('dist/css/style-rtl.css') }}" rel="stylesheet">
    @else
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dist/css/style.css') }}" rel="stylesheet">
    @endif
</head>

<style>
    /* Modern Course Detail Page Styles */
    .course-hero {
        background: linear-gradient(rgba(24, 29, 56, 0.8), rgba(24, 29, 56, 0.9)), 
                    url("{{ $instance->course->image ? asset('storage/' . $instance->course->image) : asset('dist/img/courses-bg.jpg') }}");
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        min-height: 400px;
        position: relative;
    }

    .course-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(33, 150, 243, 0.2) 0%, rgba(156, 39, 176, 0.2) 100%);
    }

    .badge-featured {
        position: absolute;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #333;
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
        z-index: 10;
    }

    .course-info-card {
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        height: 100%;
    }

    .course-info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    }

    .course-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 300px;
    }

    .course-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .course-info-card:hover .course-image-wrapper img {
        transform: scale(1.05);
    }

    .course-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
    }

    .course-price-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    .course-price-card h4 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .course-price-card .original-price {
        text-decoration: line-through;
        opacity: 0.7;
        font-size: 1.1rem;
    }

    .course-details-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .course-details-list li {
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .course-details-list li:last-child {
        border-bottom: none;
    }

    .course-details-list i {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.9rem;
    }

    .course-content-section {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .course-content-section h3 {
        color: #181d38;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #667eea;
        display: inline-block;
    }

    .stage-card {
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
    }

    .stage-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .stage-header {
        padding: 15px 20px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stage-header.completed { background: linear-gradient(135deg, #28a745, #20c997); }
    .stage-header.in-progress { background: linear-gradient(135deg, #007bff, #00d2ff); }
    .stage-header.delayed { background: linear-gradient(135deg, #dc3545, #ff6b6b); }
    .stage-header.not-started { background: linear-gradient(135deg, #6c757d, #adb5bd); }

    .stage-body {
        padding: 20px;
        background: #f8f9fa;
    }

    .stage-progress {
        height: 8px;
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
        margin: 15px 0;
    }

    .stage-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        transition: width 0.5s ease;
    }

    .instructor-card {
        text-align: center;
        padding: 20px;
        border-radius: 10px;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    .instructor-card:hover {
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .instructor-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 15px;
        border: 4px solid #667eea;
    }

    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 40px;
        text-align: center;
        margin: 40px 0;
    }

    .btn-register {
        background: linear-gradient(135deg, #FF6B6B, #EE5A24);
        border: none;
        padding: 15px 40px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(255, 107, 107, 0.4);
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
        background: linear-gradient(135deg, #EE5A24, #FF6B6B);
    }

    .btn-call {
        background: transparent;
        border: 2px solid white;
        color: white;
        padding: 12px 30px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-call:hover {
        background: white;
        color: #667eea;
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(255, 255, 255, 0.3);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .stat-item {
        text-align: center;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-5px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .course-hero {
            min-height: 300px;
        }

        .course-image-wrapper {
            height: 250px;
        }

        .cta-section {
            padding: 25px 15px;
        }

        .btn-register, .btn-call {
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            @if ($settings && $settings->navwebSiteLogo)
                <img src="{{ asset('storage/' . $settings->navwebSiteLogo) }}" style="height: auto; width: 50%;" alt="Logo">
            @else
                <img src="{{ asset('dist/img/Logo.png') }}" style="height: 50px;" alt="Logo">
            @endif
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('navbar.home') }}</a>
                <a href="{{ route('aboutus') }}" class="nav-item nav-link">{{ __('navbar.about') }}</a>
                <a href="{{ route('courses') }}" class="nav-item nav-link {{ request()->routeIs('courses') ? 'active' : '' }}">{{ __('navbar.courses') }}</a>
                <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('navbar.contact') }}</a>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">{{ __('Join Now') }}<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Course Hero Section -->
    <div class="container-fluid course-hero mb-5">
        <div class="container py-5">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-lg-8 text-center text-white">
                    <span class="badge bg-warning text-dark px-4 py-2 mb-3">{{ $instance->course->courseType?->name ?? __('General') }}</span>
                    <h1 class="display-4 fw-bold mb-3">{{ $instance->course->title }}</h1>
                    <p class="lead mb-4">{{ Str::limit(strip_tags($instance->course->description ?? ''), 200) }}</p>
                    
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number">{{ $instance->enrolled_count }}</div>
                            <div class="stat-label">{{ __('Enrolled') }}</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $instance->duration_days }}</div>
                            <div class="stat-label">{{ __('Days') }}</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                @if($instance->discounted_price && $instance->discounted_price < $instance->price)
                                    {{ number_format($instance->discounted_price, 2) }}
                                @else
                                    {{ number_format($instance->price, 2) }}
                                @endif
                            </div>
                            <div class="stat-label">{{ $settings?->currency ?? 'EGP' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($instance->is_featured)
            <span class="badge badge-featured">{{ __('Featured') }}</span>
        @endif
    </div>
    <!-- Course Hero Section End -->

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row g-4">
            <!-- Left Sidebar: Course Info -->
            <div class="col-lg-4">
                <div class="course-info-card">
                    <div class="course-image-wrapper">
                        <img src="{{ $instance->course->image ? asset('storage/' . $instance->course->image) : asset('dist/img/default-course.jpg') }}"
                            alt="{{ $instance->course->title }}">
                        <span class="badge course-badge bg-primary">{{ $instance->course->courseType?->name ?? __('General') }}</span>
                    </div>

                    <div class="card-body p-4">
                        <!-- Price Card -->
                        <div class="course-price-card">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                @if($instance->discounted_price && $instance->discounted_price < $instance->price)
                                    <span class="original-price">{{ number_format($instance->price, 2) }} {{ $settings?->currency ?? 'EGP' }}</span>
                                    <span class="badge bg-danger">{{ __('Discount') }}</span>
                                @endif
                            </div>
                            <h4 class="mb-0">{{ number_format($instance->discounted_price ?? $instance->price, 2) }}</h4>
                            <small>{{ $settings?->currency ?? 'EGP' }}</small>
                        </div>

                        <!-- Course Details -->
                        <ul class="course-details-list">
                            <li>
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <div class="text-muted small">{{ __('Start Date') }}</div>
                                    <div class="fw-bold">{{ $instance->start_date->translatedFormat('l, F j, Y') }}</div>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <div>
                                    <div class="text-muted small">{{ __('Duration') }}</div>
                                    <div class="fw-bold">{{ $instance->duration_days }} {{ __('Days') }}</div>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-users"></i>
                                <div>
                                    <div class="text-muted small">{{ __('Capacity') }}</div>
                                    <div class="fw-bold">{{ $instance->enrolled_count }} / {{ $instance->max_students }} {{ __('Students') }}</div>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <div class="text-muted small">{{ __('Location') }}</div>
                                    <div class="fw-bold">{{ $instance->room?->name ?? __('Online') }}</div>
                                </div>
                            </li>
                        </ul>

                        <!-- CTA Buttons -->
                        <div class="d-grid gap-3 mt-4">
                            @if($instance->status === 'open' && $instance->enrolled_count < $instance->max_students)
                                <a href="{{ route('student.registeration', $instance->id) }}"
                                class="btn btn-register">
                                    <i class="fas fa-user-plus me-2"></i> {{ __('Register Now') }}
                                </a>
                            @else
                                <button class="btn btn-outline-secondary btn-lg" disabled>
                                    <i class="fas fa-lock me-2"></i> {{ __('Registration Closed') }}
                                </button>
                            @endif

                            <a href="tel:{{ $settings?->phone_1 ?? '01064693029' }}"
                            class="btn btn-call">
                                <i class="fas fa-phone me-2"></i> {{ __('Call Us') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Course Details -->
            <div class="col-lg-8">
                <!-- Course Description -->
                <div class="course-content-section">
                    <h3><i class="fas fa-info-circle me-2"></i>{{ __('Course Description') }}</h3>
                    <div class="course-description">
                        {!! $instance->course->description ?? __('No description available.') !!}
                    </div>
                </div>

                <!-- Course objectives -->
                <div class="course-content-section">
                    <h3><i class="fas fa-info-circle me-2"></i>{{ __('Course objectives') }}</h3>
                    <div class="course-description">
                        {!! $instance->course->objectives_en ?? __('No objectives available.') !!}
                    </div>
                </div>

                
                <!-- Course requirements -->
                <div class="course-content-section">
                    <h3><i class="fas fa-info-circle me-2"></i>{{ __('Course Requirements') }}</h3>
                    <div class="course-description">
                        {!! $instance->course->requirements_en ?? __('No requirements available.') !!}
                    </div>
                </div>

                
                <!-- Course outcomes -->
                <div class="course-content-section">
                    <h3><i class="fas fa-info-circle me-2"></i>{{ __('Course Outcomes') }}</h3>
                    <div class="course-description">
                        {!! $instance->course->outcomes_en ?? __('No outcomes available.') !!}
                    </div>
                </div>


                <!-- Course Stages -->
                @if($instance->lectures && $instance->lectures->count() > 0)
                <div class="course-content-section">
                    <h3><i class="fas fa-tasks me-2"></i>{{ __('Course Curriculum') }}</h3>
                    <p class="text-muted mb-4">{{ __('Total Lectures') }}: {{ $instance->lectures->count() }}</p>

                    <div class="accordion" id="stagesAccordion">
                        @foreach($instance->lectures as $index => $lecture)
                        <div class="stage-card">
                            <div class="stage-header in-progress">
                                <div>
                                    <h5 class="mb-0">
                                        <i class="fas fa-play-circle me-2"></i>
                                        {{ $lecture->title ?? __('Lecture') }} #{{ $index + 1 }}
                                    </h5>
                                    <small>{{ $lecture->start_time?->format('g:i A') }} - {{ $lecture->end_time?->format('g:i A') }}</small>
                                </div>
                                <div class="text-right">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="stage-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <p class="mb-1"><strong><i class="fas fa-calendar me-2"></i>{{ __('Date') }}:</strong></p>
                                        <p>{{ $lecture->start_time?->format('M d, Y') ?? __('TBA') }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <p class="mb-1"><strong><i class="fas fa-clock me-2"></i>{{ __('Time') }}:</strong></p>
                                        <p>{{ $lecture->start_time?->format('g:i A') }} - {{ $lecture->end_time?->format('g:i A') }}</p>
                                    </div>
                                    <div class="col-12">
                                        <p class="mb-1"><strong><i class="fas fa-map-marker-alt me-2"></i>{{ __('Location') }}:</strong></p>
                                        <p>{{ $lecture->room?->name ?? __('To be announced') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- What You'll Learn -->
                @if($instance->course->learning_outcomes)
                <div class="course-content-section">
                    <h3><i class="fas fa-graduation-cap me-2"></i>{{ __("What You'll Learn") }}</h3>
                    <ul class="list-group list-group-flush">
                        @foreach(explode("\n", $instance->course->learning_outcomes) as $outcome)
                            @if(trim($outcome))
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                {{ trim($outcome) }}
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Requirements -->
                @if($instance->course->requirements)
                <div class="course-content-section">
                    <h3><i class="fas fa-list-check me-2"></i>{{ __('Requirements') }}</h3>
                    <ul class="list-group list-group-flush">
                        @foreach(explode("\n", $instance->course->requirements) as $requirement)
                            @if(trim($requirement))
                            <li class="list-group-item">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                {{ trim($requirement) }}
                            </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- CTA Section -->
                <div class="cta-section">
                    <h3 class="mb-3">{{ __('Ready to Start Your Journey?') }}</h3>
                    <p class="mb-4">{{ __('Join thousands of students who have transformed their careers with our courses.') }}</p>
                    <div class="d-grid gap-3 d-md-flex justify-content-center">
                        @if($instance->status === 'open' && $instance->enrolled_count < $instance->max_students)
                            <a href="{{ route('student.registeration', $instance->id) }}" class="btn btn-register">
                                <i class="fas fa-user-plus me-2"></i> {{ __('Enroll Now') }}
                            </a>
                        @endif
                        <a href="tel:{{ $settings?->phone_1 ?? '01064693029' }}" class="btn btn-call">
                            <i class="fas fa-phone me-2"></i> {{ __('Contact Us') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">{{ __('footer.quick_link') }}</h4>
                    <a class="btn btn-link" href="{{ route('home') }}">{{ __('footer.home') }}</a>
                    <a class="btn btn-link" href="{{ route('aboutus') }}">{{ __('footer.about_us') }}</a>
                    <a class="btn btn-link" href="{{ route('courses') }}">{{ __('footer.courses') }}</a>
                    <a class="btn btn-link" href="{{ route('contact') }}">{{ __('footer.contact_us') }}</a>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">{{ __('footer.contact') }}</h4>
                    <p class="mb-2">
                        <i class="fa fa-phone-alt me-3"></i>
                        {{ $settings->where('key', 'phone1')->first()?->value ?? '+20 100 000 0000' }}
                    </p>
                    <p class="mb-2">
                        <i class="fa fa-phone-alt me-3"></i>
                        {{ $settings->where('key', 'phone2')->first()?->value ?? '+20 100 000 0000' }}
                    </p>
                    <p class="mb-2">
                        <i class="fa fa-envelope me-3"></i>
                        {{ $settings->where('key', 'EmailAddress')->first()?->value ?? 'info@enskipa.com' }}
                    </p>
                    <div class="d-flex pt-2">
                        @if($settings->where('key', 'Xlink')->first()?->value)
                            <a class="btn btn-outline-light btn-social" href="{{ $settings->where('key', 'Xlink')->first()?->value }}" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif
                        @if($settings->where('key', 'Facebooklink')->first()?->value)
                            <a class="btn btn-outline-light btn-social" href="{{ $settings->where('key', 'Facebooklink')->first()?->value }}" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if($settings->where('key', 'Linkedinlink')->first()?->value)
                            <a class="btn btn-outline-light btn-social" href="{{ $settings->where('key', 'Linkedinlink')->first()?->value }}" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        @endif
                        @if($settings->where('key', 'instegramApplink')->first()?->value)
                            <a class="btn btn-outline-light btn-social" href="{{ $settings->where('key', 'instegramApplink')->first()?->value }}" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif 
                        @if($settings->where('key', 'TiktokLink')->first()?->value)
                            <a class="btn btn-outline-light btn-social" href="{{ $settings->where('key', 'TiktokLink')->first()?->value }}" title="TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif
                    </div>
                </div> 
                
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">{{ __('footer.location') }}</h4> 
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <iframe 
                            class="position-relative rounded w-100 h-100" 
                            style="min-height: 150px;"
                            src="{{ $settings->where('key', 'map_iframe')->first()?->value ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3454.7196069736593!2d31.23571131508487!3d30.04441998188152!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145841f5a5a1b6b1%3A0x40c14484fb8e6e0!2sCairo%2C%20Egypt!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus' }}" 
                            frameborder="0" 
                            allowfullscreen="" 
                            aria-hidden="false"
                            tabindex="0">
                        </iframe>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6" style="margin-top: 95px !important;"> 
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <img 
                            src="{{ asset('storage/' . $settings->where('key', 'webSiteLogo')->first()?->value ?? 'default-logo.png') }}" 
                            alt="{{ $WebsiteName }}" 
                            style="max-width: 100%;" 
                            class="mb-3">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="{{ route('home') }}">{{ $WebsiteName }}</a>, 
                        {{ __('footer.all_right_reserved') }}.
                        {{ __('footer.designed_by') }} 
                        <a class="border-bottom" href="https://htmlcodex.com" target="_blank">
                            {{ __('footer.company_name') }}
                        </a>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="{{ route('home') }}">{{ __('footer.home') }}</a>
                            <a href="{{ route('aboutus') }}">{{ __('footer.about_us') }}</a>
                            <a href="{{ route('contact') }}">{{ __('footer.contact_us') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('dist/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('dist/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('dist/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('dist/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('dist/js/main.js') }}"></script>

    <script>
        // Initialize WOW.js
        new WOW().init();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Auto-hide spinner
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('spinner').style.display = 'none';
            }, 500);
        });
    </script>
</body>

</html>