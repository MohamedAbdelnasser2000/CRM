<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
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

    <title>{{ $WebsiteName }}</title>
    <meta name="keywords" content="">
    <meta name="description" content="">

    <!-- Open Graph / Social Meta -->
    <meta property="og:title" content="{{ $WebsiteName }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $favicon }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    <link rel="icon" type="image/png" href="{{ $favicon }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('dist/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    @if($locale == 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
        <link href="{{ asset('dist/css/style-rtl.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('dist/css/style.css') }}" rel="stylesheet">
    @endif
        
</head>
<style>
    .alert-light {
        color: rgba(255, 255, 255, 0.7);
        background-color: rgba(255, 255, 255, 0.9);
        border-color: rgba(255, 255, 255, 0.9);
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
                <img src="{{ asset('storage/' . $settings->navwebSiteLogo) }}" style="height: auto;width: 50%;" alt="Logo">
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

    <div class="container py-5">
        <div class="row">
            <!-- ✅ Course Summary -->
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="position-relative">
                        @if($courseInstance->course->image)
                            <img src="{{ asset('storage/' . $courseInstance->course->image) }}"
                                 class="w-100" height="200" style="object-fit: cover;" alt="{{ $courseInstance->course->title }}">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                <i class="bi bi-book h1 text-muted"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 start-0 bg-primary text-white px-2 py-1">
                            <small>{{ $courseInstance->course->category?->name ?? 'General' }}</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2">{{ $courseInstance->course->title }}</h4>
                        <p class="text-muted mb-3">{{ Str::limit($courseInstance->course->description, 120) }}</p>

                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar me-2 text-primary"></i>
                            <small>{{ \Carbon\Carbon::parse($courseInstance->start_date)->translatedFormat('d M Y') }}
                                → {{ \Carbon\Carbon::parse($courseInstance->end_date)->translatedFormat('d M Y') }}
                            </small>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-clock me-2 text-primary"></i>
                            <small>{{ $courseInstance->total_hours }} ساعة | {{ $courseInstance->sessions_count }} محاضرة</small>
                        </div>

                        <div class="alert alert-light border rounded-3 p-3 mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="h5 mb-0"></strong>
                                <span class="h4 text-success fw-bold">
                                    @if($courseInstance->price > 0)
                                        {{ number_format($courseInstance->price, 2) }} EGP
                                    @else
                                        <span class="text-primary">{{ __('Free') }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Enrollment Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-header bg-white border-0">
                        <h3 class="mb-0 text-center text-md-start">
                            <i class="bi bi-person-plus text-primary me-2"></i>
                            {{ __('Enroll in this course') }}
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <form id="enrollment-form" novalidate>
                            <!-- Hidden fields -->
                            <input type="hidden" name="preferred_instance_id" value="{{ $courseInstance->id }}">
                            <input type="hidden" name="lead_source_id" value="f4de2a3c-05ee-49ed-8088-c0b60e415311"> {{-- 👈 المصدر الثابت --}}
                            
                            <!-- Step 1: Student Info -->
                            <div class="step" data-step="1">
                                <h5 class="mb-4 pb-2 border-bottom">{{ __('Your Information') }}</h5>

                                @auth
                                    <div class="alert alert-success d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-2"></i>
                                        <div>
                                            <strong>{{ auth()->user()->name }}</strong><br>
                                            <small>{{ auth()->user()->email }}</small>
                                        </div>
                                    </div>
                                    <input type="hidden" name="student_id" value="{{ auth()->user()->student?->id }}">
                                    <input type="hidden" name="full_name" value="{{ auth()->user()->name }}">
                                    <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                                    <!-- يمكنك إضافة رقم الهاتف من profile إذا وُجد -->
                                @else
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('Full Name') }} <span class="text-danger">*</span></label>
                                            <input type="text" name="full_name" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">{{ __('Phone') }} <span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" class="form-control" required>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">{{ __('Email') }} <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" required>
                                        </div>
                                    </div>
                                @endauth

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="button" class="btn btn-primary px-4" onclick="nextStep(2)">
                                        {{ __('Continue') }} <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}-short"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Review -->
                            <div class="step d-none" data-step="2">
                                <h5 class="mb-4 pb-2 border-bottom">{{ __('Review & Confirm') }}</h5>

                                <div class="bg-light p-3 rounded mb-3">
                                    <h6 class="mb-3"><i class="bi bi-book me-2"></i> {{ $courseInstance->course->title }}</h6>
                                    <ul class="list-unstyled small">
                                        <li><i class="bi bi-calendar me-2"></i> {{ $courseInstance->schedule_summary }}</li>
                                        <li><i class="bi bi-geo-alt me-2"></i> {{ $courseInstance->location ?? __('Online') }}</li>
                                        <li><i class="bi bi-cash me-2"></i> 
                                            @if($courseInstance->price > 0)
                                                {{ number_format($courseInstance->price, 2) }} EGP
                                            @else
                                                {{ __('Free') }}
                                            @endif
                                        </li>
                                    </ul>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep(1)">
                                        <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-short"></i> {{ __('Back') }}
                                    </button>
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="bi bi-check2-circle me-1"></i> {{ __('Confirm Enrollment') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;

            window.nextStep = function(step) {
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('d-none');
                document.querySelector(`.step[data-step="${step}"]`).classList.remove('d-none');
                currentStep = step;
            };

            window.prevStep = function(step) {
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('d-none');
                document.querySelector(`.step[data-step="${step}"]`).classList.remove('d-none');
                currentStep = step;
            };

            document.getElementById('enrollment-form')?.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);

                fetch("{{ route('frontend.enroll.store') }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: res.message,
                            confirmButtonText: "{{ __('OK') }}"
                        }).then(() => {
                            if (res.redirect) window.location.href = res.redirect;
                        });
                    } else {
                        let msg = '{{ __('Please check the form and try again.') }}';
                        if (res.errors) {
                            msg = Object.values(res.errors).flat().join('<br>');
                        }
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('Oops!') }}',
                            html: msg
                        });
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __('Network Error') }}',
                        text: '{{ __('Please check your internet connection.') }}'
                    });
                });
            });
        });
    </script>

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
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('dist/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('dist/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('dist/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('dist/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('dist/js/main.js') }}"></script>
</body>
</html>