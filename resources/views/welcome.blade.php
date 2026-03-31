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
                ? ($settings->where('key', 'webSiteName_Ar')->first()?->value ?? config('app.name')) 
                : ($settings->where('key', 'webSiteName_En')->first()?->value ?? config('app.name'));
        } else {
            $WebsiteName = config('app.name'); 
        }

        $favicon = $settings?->where('key', 'navwebSiteLogo')->first()?->value 
            ? asset('storage/' . $settings->where('key', 'navwebSiteLogo')->first()?->value) 
            : asset('dist/img/default-avatar.png');
    @endphp

    <title>{{ $WebsiteName }}</title>
    <meta name="keywords" content="">
    <meta name="description" content="">

    <!-- Open Graph / Social Meta (اختياري) -->
    <meta property="og:title" content="{{ $WebsiteName }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $favicon }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $favicon }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    @if($locale == 'ar')
        <!-- Libraries Stylesheet -->
        <link href="{{ asset('dist/lib/animate/animate.min.css') }}" rel="stylesheet">
        <!-- ✅ حذف owlcarousel المحلي واستخدام CDN فقط لتجنب التعارض -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
        <link href="{{ asset('dist/css/style-rtl.css') }}" rel="stylesheet">
    @else
        <!-- Libraries Stylesheet -->
        <link href="{{ asset('dist/lib/animateen/animate.min.css') }}" rel="stylesheet">
        <!-- ✅ حذف owlcarousel المحلي واستخدام CDN فقط لتجنب التعارض -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

        <link href="{{ asset('dist/css/bootstrapen.min.css') }}" rel="stylesheet">
        <link href="{{ asset('dist/css/styleen.css') }}" rel="stylesheet">
    @endif
</head>
<style>
    /* ✅ تعديل خاص للغة العربية: ضمان امتداد الصورة كامل الارتفاع */
[dir="rtl"] .fullscreen-carousel .owl-item img.fullscreen-image {
    height: 100vh !important;
    min-height: 100vh !important;
    width: 100% !important;
    object-fit: cover !important;
    overflow: hidden;
}
/* ✅ أزرار التنقل داخل الصورة (Overlay) */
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
    background: rgba(0, 0, 0, 0.3);
    color: white;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
    font-size: 20px;
    backdrop-filter: blur(2px);
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.fullscreen-carousel .owl-nav .owl-prev:hover,
.fullscreen-carousel .owl-nav .owl-next:hover {
    background: rgba(0, 0, 0, 0.6);
    transform: translateY(-50%) scale(1.1);
}

.fullscreen-carousel .owl-nav .owl-prev {
    left: 20px;
}

.fullscreen-carousel .owl-nav .owl-next {
    right: 20px;
}

/* ✅ دعم RTL */
[dir="rtl"] .fullscreen-carousel .owl-nav .owl-prev {
    left: unset;
    right: 20px;
}

[dir="rtl"] .fullscreen-carousel .owl-nav .owl-next {
    right: unset;
    left: 20px;
}

/* ✅ إخفاء الأزرار على الجوال */
@media (max-width: 767px) {
    .fullscreen-carousel .owl-nav {
        display: none;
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
            <img
                src="{{ asset('storage/'.$settings->where('key', 'navwebSiteLogo')->first()?->value ?? 'default-logo.png') }}"
                style="max-height:60px"
                alt="Logo">
        </a>

        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('navbar.home') }}</a>
                <a href="{{ route('aboutus') }}" class="nav-item nav-link {{ request()->routeIs('aboutus') ? 'active' : '' }}">{{ __('navbar.about') }}</a>
                <a href="{{ route('courses') }}" class="nav-item nav-link {{ request()->routeIs('courses') ? 'active' : '' }}">{{ __('navbar.courses') }}</a>
                <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('navbar.contact') }}</a>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">{{ __('navbar.joinnow') }}<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Banners Start -->
    <div class="container-fluid p-0">
        <div class="owl-carousel owl-theme fullscreen-carousel">
            @foreach($Banners as $slider)
                @php
                    $locale = app()->getLocale();
                    $imageName = $slider->image ?? 'default-blog-hero.jpg';
                    // ✅ التحقق من وجود الصورة في public/storage
                    $fullPath = public_path('storage/' . $imageName);
                    if (!file_exists($fullPath)) {
                        $imageName = 'default-blog-hero.jpg';
                    }
                    $title = $locale === 'ar' ? $slider->title_ar : $slider->title_en;
                    $description = $locale === 'ar' ? $slider->description_ar : $slider->description_en;
                    $buttonText = $locale === 'ar' ? $slider->button_title_ar : $slider->button_title_en;
                    $buttonLink = $slider->button_link ?: '#';
                @endphp
                <div class="position-relative fullscreen-slide">
                    <img 
                    class="img-fluid fullscreen-image" 
                    src="{{ asset('storage/' . $imageName) }}"
                    alt="{{ $title }}"
                    loading="eager"
                    decoding="async"
                    fetchpriority="high">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center fullscreen-overlay" style="background: rgba(24, 29, 56, .7);">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-sm-10 col-lg-8">
                                    <h1 class="display-3 text-white">{{ $title }}</h1>
                                    <p class="fs-5 text-white mb-4 pb-2">{{ $description }}</p>
                                    <a href="{{ $buttonLink }}" class="btn btn-primary py-md-3 px-md-5 me-3">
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
    <!-- Banners End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                @foreach($services as $service)
                    @php
                        $serviceTitle = app()->getLocale() == 'ar' ? $service->services_titleAR : $service->services_titleEN;
                        $serviceDescription = app()->getLocale() == 'ar' ? $service->services_descriptionAR : $service->services_descriptionEN;
                    @endphp
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3 service-card">
                        <div class="p-4 d-flex flex-column">
                            <i class="{{$service->icon}}"></i>
                            <h5 class="mb-3 service-title">{{$serviceTitle}}</h5>
                            <p class="service-desc">{{$serviceDescription}}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">{{ __('navbar.ABOUTUS') }}</h6>
                @php
                    $WhyChooseUsTitel = app()->getLocale() == 'ar' ? $settings->where('key', 'WhyChooseUs_titleAR')->first()?->value : $settings->where('key', 'WhyChooseUs_titleEN')->first()?->value;
                @endphp
                <h1 class="mb-5">{{ $WhyChooseUsTitel }}</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{ asset('storage/' . $settings->where('key', 'WhyChooseUs_image')->first()?->value) }}" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    @foreach($aboutustitels as $aboutustitel)
                        @php
                            $aboutTitle = app()->getLocale() == 'ar' ? $aboutustitel->title_ar : $aboutustitel->title_en;
                        @endphp
                    <p class="mb-4">{{ $aboutTitle }}</p>
                    @endforeach
                    <div class="row gy-2 gx-4 mb-4">
                        @foreach($features as $feature)
                            @php
                                $featureTitle = app()->getLocale() == 'ar' ? $feature->title_ar : $feature->title;
                            @endphp
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="{{ $feature->icon }}"></i>{{ $featureTitle }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- OurMission Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">{{ __('navbar.OurMission') }}</h6>
                @php
                    $OurMissionTitel = app()->getLocale() == 'ar' ? $settings->where('key', 'ourmissionTitel_Ar')->first()?->value : $settings->where('key', 'ourmissionTitel_En')->first()?->value;
                @endphp
                <h1 class="mb-5">{{ $OurMissionTitel }}</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    @foreach($OurMissiontitels as $OurMissiontitel)
                        @php
                            $Title = app()->getLocale() == 'ar' ? $OurMissiontitel->title_ar : $OurMissiontitel->title_en;
                        @endphp
                        <p class="mb-4">{{ $Title }}</p>
                    @endforeach
                    <div class="row gy-2 gx-4 mb-4">
                    @foreach($OurMission as $OurMissionItem)
                        @php
                            $MissionItemTitle = app()->getLocale() == 'ar' ? $OurMissionItem->title_ar : $OurMissionItem->title;
                        @endphp
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="{{ $OurMissionItem->icon }}"></i>{{ $MissionItemTitle }}</p>
                        </div>
                    @endforeach
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{ asset('storage/' . $settings->where('key', 'ourmissionimage')->first()?->value) }}" alt="" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- OurMission End -->

    <!-- Our Vision Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">{{ __('navbar.OURVISION') }}</h6>
                @php
                    $ourvisionTitel = app()->getLocale() == 'ar' ? $settings->where('key', 'ourvisionTitel_Ar')->first()?->value : $settings->where('key', 'ourvisionTitel_En')->first()?->value;
                @endphp
                <h1 class="mb-5">{{ $ourvisionTitel }}</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{ asset('storage/' . $settings->where('key', 'ourvisionimage')->first()?->value) }}" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    @foreach($OurVisiontitels as $OurVisiontitel)
                        @php
                            $ourvisionTitle = app()->getLocale() == 'ar' ? $OurVisiontitel->title_ar : $OurVisiontitel->title_en;
                        @endphp
                    <p class="mb-4">{{ $ourvisionTitle }}</p>
                    @endforeach
                    <div class="row gy-2 gx-4 mb-4">
                        @foreach($OurVision as $feature)
                            @php
                                $featureTitle = app()->getLocale() == 'ar' ? $feature->title_ar : $feature->title;
                            @endphp
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="{{ $feature->icon }}"></i>{{ $featureTitle }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Vision End -->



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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    @if($locale == 'ar')
    <script src="{{ asset('dist/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('dist/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('dist/lib/waypoints/waypoints.min.js') }}"></script>
    <!-- ✅ Owl Carousel من CDN (بدون تكرار) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('dist/js/main.js') }}"></script>

    <!-- Owl Carousel Activation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isRTL = document.documentElement.dir === 'rtl';
            
            // تفعيل Owl Carousel
            $('.owl-carousel').owlCarousel({
                items: 1,
                loop: true,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                rtl: isRTL,
                // ✅ تحسينات الأداء:
                lazyLoad: true,              // تحميل الصور عند الاقتراب منها
                autoHeight: true,            // يمنع CLS عند تحميل الشرائح
                responsiveRefreshRate: 200,  // تقليل إعادة الحساب
                responsive: {
                    0: { nav: false },
                    768: { nav: true }
                }
            });

            // تفعيل WOW.js
            new WOW().init();
        });
    </script>
    @else
    <script src="{{ asset('dist/lib/wowen/wow.min.js') }}"></script>
    <script src="{{ asset('dist/lib/easingen/easing.min.js') }}"></script>
    <script src="{{ asset('dist/lib/waypointsen/waypoints.min.js') }}"></script>
    <!-- ✅ Owl Carousel من CDN (بدون تكرار) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('dist/js/mainen.js') }}"></script>

    <!-- Owl Carousel Activation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isRTL = document.documentElement.dir === 'rtl';
            
            // تفعيل Owl Carousel
            $('.owl-carousel').owlCarousel({
                items: 1,
                loop: true,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                rtl: isRTL,
                // ✅ تحسينات الأداء:
                lazyLoad: true,              // تحميل الصور عند الاقتراب منها
                autoHeight: true,            // يمنع CLS عند تحميل الشرائح
                responsiveRefreshRate: 200,  // تقليل إعادة الحساب
                responsive: {
                    0: { nav: false },
                    768: { nav: true }
                }
            });

            // تفعيل WOW.js
            new WOW().init();
        });
    </script>
    @endif
</body>

</html>