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
    .page-header 
    {
        background: linear-gradient(rgba(24, 29, 56, 0.7),rgba(24, 29, 56, 0.7)),url("{{ $courseType->image ? asset('storage/' . $courseType->image) : asset('dist/img/cources.jpg') }}");
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        min-height: 275px;
    }
    .course-title {
    min-height: 3rem; /* مثال: يكفي لسطرين تقريبًا (حسب الخط) */
    display: -webkit-box;
    -webkit-line-clamp: 2; /* حد أقصى سطرين */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.fixed-card-height {
    display: flex;
    flex-direction: column;
    height: 100%; /* مهم مع col-*** */
}

.fixed-card-height .text-center {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.fixed-card-height .d-flex.border-top {
    margin-top: auto;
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


    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                 
            </div>
        </div>
    </div>
    <!-- Header End -->



<div class="container my-4">
    <div class="text-center mb-4">
        <h1 class="display-5">{{ $courseType->name }}</h1>
        @if($courseType->description)
            <div class="lead">{!! $courseType->description !!}</div>
        @endif
    </div>
    <!-- Courses Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
            <h1 class="mb-5">{{ __('Popular Courses') }}</h1>
        </div>
            <div class="row g-4 justify-content-center">
                @foreach($courseType->courses as $index => $course)
                    @php
                        $delay = 0.1 + ($index * 0.2); // 0.1s, 0.3s, 0.5s... للتأثير التسلسلي
                    @endphp
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $delay }}s">
                            <div class="course-item bg-light fixed-card-height">
                                <div class="position-relative overflow-hidden">
                                <img class="img-fluid w-100"
                                    src="{{ $course->image ? asset('storage/' . $course->image) : asset('dist/img/default-course.jpg') }}"
                                    alt="{{ $course->title }}"
                                    style="height: 200px; object-fit: cover;">

                                <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                    
                                </div>
                            </div>

                            <div class="text-center p-4 pb-0">
                                <h5 class="mb-4 course-title">{{ $course->title }}</h5>
                            </div>

                            <div class="d-flex border-top">
                        <a href="{{ route('courses.student.showCourseDetails', [$courseType->slug, $course->slug]) }}"
                                       class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end"
                                       style="border-radius: 30px 0 0 30px;width: 100%;">
                                        {{ __('Read More') }}
                                    </a> 
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
    </div>
</div>
<!-- Courses End -->
</div>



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
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/lib/wow/wow.min.js"></script>
    <script src="../dist/lib/easing/easing.min.js"></script>
    <script src="../dist/lib/waypoints/waypoints.min.js"></script>
    <script src="../dist/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="../dist/js/main.js"></script>
</body>

</html>