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

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('dist/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->

    <!-- Template Stylesheet -->
    @if($locale == 'ar')
    <!-- استخدم Bootstrap RTL من CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="{{ asset('dist/css/style-rtl.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('dist/css/style.css') }}" rel="stylesheet">
    @endif
        
</head>
<style>
    .page-header{
        background-image:  linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url('{{ $course && $course->image ? asset('storage/' . $course->image) : asset('dist/img/header.jpg') }}');
    }
    @media (min-width: 1200px) {
        .display-3 {
            font-size: 5rem;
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


    <!-- Header Start -->
    <div class="container-fluid bg-primary py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 text-white animated slideInDown">{{ $course->title }}</h1>
                     
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


<div class="container-xxl py-5">
    <div class="container">
 

        <div class="row g-4 justify-content-center">
            @forelse($course->instances as $index => $instance)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 0.1 + ($index * 0.2) }}s">
                    <div class="course-item bg-light h-100">
                        <!-- الصورة -->
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" 
                                 src="{{ $instance->course->image ? asset('storage/' . $instance->course->image) : asset('dist/img/course-' . (($index % 3) + 1) . '.jpg') }}" 
                                 alt="{{ $instance->course->title }}"
                                 style="height: 200px; object-fit: cover;">
                            
                            <!-- الأزرار -->
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="{{ route('courses.detailz', [$instance->course->slug, $instance->id]) }}"
                                    class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end"
                                    style="border-radius: 30px 0 0 30px;">
                                        {{ __('Detailz') }}
                                </a>
                                @if($instance->status === 'open' && $instance->enrolled_count < $instance->max_students)
                                    <a href="{{ route('student.registeration', $instance->id) }}"
                                       class="flex-shrink-0 btn btn-sm btn-success px-3"
                                       style="border-radius: 0 30px 30px 0;">
                                        <i class="fas fa-user-plus"></i> {{ __('Join Now') }}
                                    </a>
                                @else
                                    <button class="flex-shrink-0 btn btn-sm btn-outline-secondary px-3" disabled
                                            style="border-radius: 0 30px 30px 0;">
                                        @if($instance->enrolled_count >= $instance->max_students)
                                            <i class="fas fa-user-times"></i> {{ __('Full') }}
                                        @elseif($instance->status !== 'open')
                                            <i class="fas fa-clock"></i> {{ __($instance->status) }}
                                        @else
                                            {{ __('Closed') }}
                                        @endif
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- المحتوى -->
                        <div class="text-center p-4 pb-0">
                            <!-- السعر -->
                            <h3 class="mb-0">
                                @if($instance->discounted_price)
                                    <del class="text-muted">{{ number_format($instance->price, 2) }}</del>
                                    <br>
                                    <span class="text-danger">{{ number_format($instance->discounted_price, 2) }} {{ __('EGP') }}</span>
                                @else
                                    {{ number_format($instance->price, 2) }} {{ __('EGP') }}
                                @endif
                            </h3>
 

                            <!-- العنوان -->
                            <h5 class="mb-4">
                                {{ $instance->start_date->format('d M Y') }}
                                @if($instance->end_date)
                                    - {{ $instance->end_date->format('d M Y') }}
                                @endif
                            </h5>
                        </div>

                        <!-- التفاصيل السفلية -->
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-chalkboard-teacher text-primary me-1"></i>
                                {{ $instance->instructor?->name ?? __('TBA') }}
                            </small>
                            <small class="flex-fill text-center border-end py-2">
                                <i class="fa fa-clock text-primary me-1"></i>
                                {{ $instance->total_hours }} {{ __('hrs') }}
                            </small>
                            <small class="flex-fill text-center py-2">
                                <i class="fa fa-user text-primary me-1"></i>
                                {{ $instance->enrolled_count }}/{{ $instance->max_students }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-circle"></i> 
                        {{ __('No sessions are currently available for this course.') }}
                    </div>
                </div>
            @endforelse
        </div>
    </div>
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
    <!-- ✅ صحيح -->
    <script src="{{ asset('dist/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('dist/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('dist/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('dist/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('dist/js/main.js') }}"></script>
</body>

</html>