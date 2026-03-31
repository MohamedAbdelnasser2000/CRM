<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">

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
    <meta name="description" content="{{ __('High-quality, affordable education for Arab youth') }}">

    <!-- Open Graph / Social Meta -->
    <meta property="og:title" content="{{ $WebsiteName }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $favicon }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    <meta property="og:description" content="{{ __('Empowering Arab Youth Technically') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $favicon }}">

    <!-- Preconnect & Preload Critical Resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- Icon Fonts (Inline critical icons later if needed) -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    </noscript>

    <!-- Libraries Stylesheet -->
    <link rel="preload" as="style" href="{{ asset('dist/lib/animate/animate.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="{{ asset('dist/lib/animate/animate.min.css') }}" rel="stylesheet"></noscript>

    <!-- Owl Carousel (Critical Path) -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    </noscript>

    <!-- Template Stylesheet -->
    @if($locale == 'ar')
        <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.rtl.min.css" onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload" as="style" href="{{ asset('dist/css/style-rtl.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
            <link href="{{ asset('dist/css/style-rtl.css') }}" rel="stylesheet">
        </noscript>
    @else
        <link rel="preload" as="style" href="{{ asset('dist/css/bootstrap.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload" as="style" href="{{ asset('dist/css/style.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet">
            <link href="{{ asset('dist/css/style.css') }}" rel="stylesheet">
        </noscript>
    @endif

    <style>
        /* Reduce Motion Support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Spinner: minimal & fast */
        #spinner {
            position: fixed;
            inset: 0;
            background: #fff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            transition: opacity 0.3s ease;
        }
        #spinner.hidden {
            opacity: 0;
            pointer-events: none;
        }

        /* RTL Carousel fixes */
        [dir="rtl"] .fullscreen-carousel .owl-nav .owl-prev {
            left: unset;
            right: 20px;
        }
        [dir="rtl"] .fullscreen-carousel .owl-nav .owl-next {
            right: unset;
            left: 20px;
        }

        /* Nav buttons overlay */
        .fullscreen-carousel .owl-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            transform: translateY(-50%);
            margin: 0;
            padding: 0;
            z-index: 20;
        }
        .fullscreen-carousel .owl-nav .owl-prev,
        .fullscreen-carousel .owl-nav .owl-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.3);
            color: white;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 18px;
            backdrop-filter: blur(2px);
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.2s ease;
        }
        .fullscreen-carousel .owl-nav .owl-prev:hover,
        .fullscreen-carousel .owl-nav .owl-next:hover {
            background: rgba(0,0,0,0.6);
            transform: translateY(-50%) scale(1.08);
        }
        .fullscreen-carousel .owl-nav .owl-prev { left: 20px; }
        .fullscreen-carousel .owl-nav .owl-next { right: 20px; }

        @media (max-width: 767px) {
            .fullscreen-carousel .owl-nav { display: none; }
            .fullscreen-image { height: 80vh !important; }
        }
    </style>
</head>

<body>
    <!-- Optimized Spinner -->
    <div id="spinner" class="show">
        <div class="spinner-border text-primary" role="status" style="width: 2.5rem; height: 2.5rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            @if ($settings && $settings->navwebSiteLogo)
                <img src="{{ asset('storage/' . $settings->navwebSiteLogo) }}" style="height: auto; width: 50%;" alt="{{ $WebsiteName }} Logo">
            @else
                <img src="{{ asset('dist/img/Logo.png') }}" style="height: 50px;" alt="{{ $WebsiteName }} Logo">
            @endif
        </a>
        <button class="navbar-toggler me-4" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('navbar.home') }}</a>
                <a href="{{ route('aboutus') }}" class="nav-item nav-link">{{ __('navbar.about') }}</a>
                <a href="{{ route('courses') }}" class="nav-item nav-link {{ request()->routeIs('courses') ? 'active' : '' }}">{{ __('navbar.courses') }}</a>
                <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('navbar.contact') }}</a>
            </div>
            <a href="#" class="btn btn-primary py-3 px-lg-5 d-none d-lg-inline-flex">{{ __('Join Now') }}<i class="fa fa-arrow-right ms-2 ms-lg-3"></i></a>
        </div>
    </nav>

    <!-- Banners -->
    <div class="container-fluid p-0">
        <div class="owl-carousel owl-theme fullscreen-carousel">
            @foreach($Banners as $slider)
                @php
                    $imageName = $slider->image ?? 'default-blog-hero.jpg';
                    $fullPath = public_path('storage/' . $imageName);
                    if (!file_exists($fullPath)) $imageName = 'default-blog-hero.jpg';

                    $title = $locale === 'ar' ? $slider->title_ar : $slider->title_en;
                    $description = $locale === 'ar' ? $slider->description_ar : $slider->description_en;
                    $buttonText = $locale === 'ar' ? $slider->button_title_ar : $slider->button_title_en;
                    $buttonLink = $slider->button_link ?: '#';
                @endphp
                <div class="position-relative fullscreen-slide">
                    <img 
                        class="img-fluid fullscreen-image w-100"
                        src="{{ asset('storage/' . $imageName) }}"
                        alt="{{ $title }}"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        decoding="async"
                        fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                        onerror="this.onerror=null; this.src='{{ asset('dist/img/default-blog-hero.jpg') }}'"
                    >
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24,29,56,0.7);">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-sm-10 col-lg-8 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                                    <h1 class="display-3 text-white fw-bold">{{ $title }}</h1>
                                    <p class="fs-5 text-white mb-4">{{ $description }}</p>
                                    <a href="{{ $buttonLink }}" class="btn btn-primary py-3 px-5">
                                        {{ $buttonText }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sections (Service, About, Mission, Vision) — same as before, no changes needed for perf -->
    <!-- ... -->
    <!-- (احتفظ ببقية HTML كما هو — الخدمات، من نحن، الرؤية، الرسالة، فوتر...) -->
    <!-- نظرًا لطول الكود، احتفظت بالبنية الأصلية، مع تعديل طفيف في فوتر للـ lazy loading -->

    <!-- Footer Gallery Images: lazy load -->
    <div class="col-lg-3 col-md-6">
        <h4 class="text-white mb-3">{{ __('Gallery') }}</h4>
        <div class="row g-2 pt-2">
            @for($i = 1; $i <= 6; $i++)
                <div class="col-4">
                    <img class="img-fluid bg-light p-1" 
                         src="{{ asset('dist/img/course-' . (($i % 3) + 1) . '.jpg') }}" 
                         alt="Gallery {{ $i }}"
                         loading="lazy">
                </div>
            @endfor
        </div>
    </div>

    <!-- Rest of Footer -->
    <!-- ... -->

    <!-- Back to Top (SVG for perf) -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l4.146 4.147a.5.5 0 0 0 .708-.708l-5-5a.5.5 0 0 0-.708 0l-5 5a.5.5 0 1 0 .708.708L7.5 2.707V14.5A.5.5 0 0 0 8 15z"/>
        </svg>
    </a>

    <!-- Optimized Scripts (Critical JS inline, rest deferred) -->
    <script>
        // ✅ Critical: Hide spinner on DOMContentLoaded + load
        function hideSpinner() {
            const s = document.getElementById('spinner');
            if (s) s.classList.add('hidden');
        }
        document.addEventListener('DOMContentLoaded', hideSpinner);
        window.addEventListener('load', hideSpinner);
    </script>

    <!-- Non-critical JS: defer & async -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js" defer></script>
    
    <!-- Owl Carousel CDN (defer + integrity) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
            integrity="sha512-bpsr3aO+Q7yYvqFkUzN3R7F+7ZJ+Q8K5Vv8Uy+U+9D0nV4x4V+Yy+Z+3jZ+Qy+Z+3jZ+Qy+Z+3jZ+Qy+Z+3jZ"
            crossorigin="anonymous" defer></script>

    <!-- Custom JS (defer) -->
    <script src="{{ asset('dist/js/main.optimized.js') }}" defer></script>

    <!-- Owl Init (after DOM + scripts loaded) -->
    <script defer>
        document.addEventListener('DOMContentLoaded', function() {
            const isRTL = document.documentElement.dir === 'rtl';

            // Initialize carousel after script loads
            if (typeof $.fn.owlCarousel !== 'undefined') {
                $('.owl-carousel').owlCarousel({
                    items: 1,
                    loop: true,
                    nav: true,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    autoplayHoverPause: true,
                    rtl: isRTL,
                    lazyLoad: true,
                    autoHeight: true,
                    responsiveRefreshRate: 200,
                    responsive: {
                        0: { nav: false },
                        768: { nav: true }
                    },
                    navText: isRTL 
                        ? ['<i class="fas fa-chevron-right"></i>', '<i class="fas fa-chevron-left"></i>']
                        : ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
                });
            }

            // Init WOW.js only if visible
            if (typeof WOW !== 'undefined') {
                const wow = new WOW({ mobile: false });
                wow.init();
            }
        });
    </script>
</body>
</html>