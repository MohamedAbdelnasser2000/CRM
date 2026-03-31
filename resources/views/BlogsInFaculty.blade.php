<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <!-- Basic Meta Tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  
  <!-- Dynamic SEO Meta Tags based on locale -->
  @if(LaravelLocalization::getCurrentLocale() == 'ar')
    <title>من نحن - UNI | تصميم تيشرتات التخرج والاحتفالات الجامعية</title>
    <meta name="description" content="UNI شركة رائدة في تصميم التيشرتات والهدايا التذكارية لطلاب الاقسام رئيسية. نقدم تصاميم مبتكرة بجودة عالية وأسعار تنافسية لتخليد ذكرى التخرج.">
    <meta name="keywords" content="تيشرتات تخرج, هدايا جامعية, ملابس تخرج, تصميم تيشرتات, UNI, احتفالات التخرج, جامعة, طلاب جامعيين">
    <meta property="og:title" content="من نحن - UNI | تصميم تيشرتات التخرج والاحتفالات الجامعية">
    <meta property="og:description" content="UNI شركة رائدة في تصميم التيشرتات والهدايا التذكارية لطلاب الاقسام رئيسية.">
    <meta name="twitter:title" content="من نحن - UNI | تصميم تيشرتات التخرج والاحتفالات الجامعية">
  @else
    <title>About Us - UNI | Custom Graduation T-Shirts & category Celebration Designs</title>
    <meta name="description" content="UNI is a leading company in designing graduation t-shirts and category memorabilia. We create innovative designs with premium quality at competitive prices.">
    <meta name="keywords" content="graduation t-shirts, category gifts, graduation apparel, custom t-shirt design, UNI, graduation celebration, college, category students">
    <meta property="og:title" content="About Us - UNI | Custom Graduation T-Shirts & category Celebration Designs">
    <meta property="og:description" content="UNI specializes in custom graduation apparel and category celebration products.">
    <meta name="twitter:title" content="About Us - UNI | Custom Graduation T-Shirts">
  @endif
  
  <!-- Canonical URL -->
  <link rel="canonical" href="{{ LaravelLocalization::getLocalizedURL(null, 'about') }}" />
  
  <!-- Favicons -->
  <link href="{{ asset('../dist/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('../dist/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Open Graph / Social Media Meta Tags -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ LaravelLocalization::getLocalizedURL(null, 'about') }}">
  <meta property="og:image" content="{{ asset('../dist/img/uni-about-social.jpg') }}">
  <meta property="og:site_name" content="UNI">
  <meta property="og:locale" content="{{ app()->getLocale() }}">
  @if(LaravelLocalization::getCurrentLocale() == 'ar')
    <meta property="og:locale:alternate" content="en">
  @else
    <meta property="og:locale:alternate" content="ar">
  @endif

  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:description" content="{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'UNI شركة رائدة في تصميم التيشرتات والهدايا التذكارية لطلاب الاقسام رئيسية.' : 'UNI specializes in custom graduation apparel and category celebration products.' }}">
  <meta name="twitter:image" content="{{ asset('../dist/img/uni-about-twitter.jpg') }}">

  <!-- JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "UNI",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('../dist/img/uni-logo.png') }}",
    "description": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'شركة متخصصة في تصميم وبيع التيشرتات والمنتجات الخاصة بتخريج الطلاب الجامعيين' : 'Specialized in designing and selling graduation t-shirts and category celebration products' }}",
    "founder": {
      "@type": "Person",
      "name": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'اسم المؤسس' : 'Founder Name' }}"
    },
    "foundingDate": "2018",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'شارع الجامعة' : 'category Street' }}",
      "addressLocality": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'المدينة' : 'City' }}",
      "addressRegion": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'المنطقة' : 'Region' }}",
      "postalCode": "12345",
      "addressCountry": "{{ LaravelLocalization::getCurrentLocale() == 'ar' ? 'المملكة العربية السعودية' : 'Saudi Arabia' }}"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+966501234567",
      "contactType": "customer service",
      "email": "info@unistore.com",
      "availableLanguage": ["Arabic","English"]
    },
    "sameAs": [
      "https://www.facebook.com/unistore",
      "https://www.instagram.com/unistore",
      "https://twitter.com/unistore"
    ]
  }
  </script>

  <!-- تحسين تحميل الخطوط بدون مشاكل CORS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Roboto:wght@300;400;500;700&display=swap" 
        rel="stylesheet"
        media="print" 
        onload="this.media='all'">
  <noscript>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&family=Roboto:wght@300;400;500;700&display=swap" 
          rel="stylesheet">
  </noscript>

  <!-- Vendor CSS Files -->
  <link href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS Files -->
  <link href="{{ asset('../dist/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('../dist/css/tiny-slider.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('../dist/css/main.css') }}" rel="stylesheet">
  <style>
    .post-thumbnail {
  width: 100%;
  height: 350px; /* يمكنك تعديل الارتفاع حسب التصميم */
  overflow: hidden;
  display: block;
  position: relative;
}

.post-thumbnail img,
.post-thumbnail video {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
    </style>
</head>

<body class="index-page">

    
    <header id="header" class="header fixed-top">
      <div class="branding d-flex align-items-center">
        <div class="container position-relative d-flex align-items-center justify-content-between">

          <!-- الشعار -->
          <a href="{{ url('/') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('../dist/img/logo.png') }}" alt="Logo"> 
            <h1 class="sitename">UNI</h1><span>.</span>
          </a>

          <!-- القائمة -->
          <nav id="navmenu" class="navmenu">
            <ul>
              <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">{{ __('Header.Home') }}</a></li>
              <li><a href="{{ url('/Blogs') }}" class="nav-link">{{ __('Header.Blogs') }}</a></li>
              <li><a href="{{ url('/Shop') }}" class="nav-link">{{ __('Header.Products') }}</a></li>
              <li><a href="{{ url('/contact') }}" class="nav-link">{{ __('Header.ContactUs') }}</a></li>

              <!-- تغيير اللغة -->
              <li class="nav-link">
                @if(App::getLocale() == 'ar')
                  <a href="{{ LaravelLocalization::getLocalizedURL('en') }}">English</a>
                @else
                  <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}">العربية</a>
                @endif
              </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
          </nav>
        </div>
      </div>
    </header>

  <main class="main">
	
		<!-- Start Hero Section -->
		 <div class="hero">
				<div class="container">
					<div class="row align-items-center">
					<div class="col-lg-5 order-lg-1 order-2">
						<div class="intro-excerpt">
						<h1>About Us</h1>
						<p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
						<div class="d-flex flex-wrap justify-content-center justify-content-lg-start">
							<a href="" class="btn btn-secondary me-2 mb-2">Shop Now</a>
							<a href="#" class="btn btn-white-outline mb-2">Explore</a>
						</div>
						</div>
					</div>
					<div class="col-lg-7 order-lg-2 order-1">
						<div class="hero-img-wrap">
						<img src="../../../dist/img/fbecf79c-36a9-4495-b7a3-fd61c45d8f08_removalai_preview.png" class="img-fluid" alt="Furniture">
						</div>
					</div>
					</div>
				</div>
			</div>
		<!-- End Hero Section -->

		

		<!-- Start Blog Section -->
		<div class="blog-section">
			<div class="container">
				
				<div class="row">
          @foreach($blogs as $blog)
          @php
            // Determine title and content based on locale
            $blogTitle = app()->getLocale() == 'ar' ? $blog->titleAr : $blog->title;
            $blogContent = app()->getLocale() == 'ar' ? $blog->contentAr : $blog->content;
            
            // Format publication date
            $publishedDate = \Carbon\Carbon::parse($blog->published_at)->locale(app()->getLocale())->translatedFormat('F j, Y');
            
            // Prepare media variables
            $hasImage = !empty($blog->image);
            $hasVideo = !empty($blog->video);
            
            // Determine text direction based on locale
            $textDirection = app()->getLocale() == 'ar' ? 'rtl' : 'ltr';
            $textAlign = app()->getLocale() == 'ar' ? 'right' : 'left';
          @endphp
          @if ($blog->is_published == '1')
          <div class="col-12 col-sm-6 col-md-4 mb-5">
						<div class="post-entry">
              @if ($hasImage)
							<a href="#" class="post-thumbnail"><img src="{{ asset('/storage/blogs/' . $blog->image) }}" alt="{{$blogTitle }}" class="img-fluid"></a>
              @elseif ($hasVideo)
              <a href="#" class="post-thumbnail">
                <video width="100%" height="100%" autoplay oncontextmenu="return false;"autoplay muted>
                  <source src="{{ asset('storage/blogs/' . $blog->video) }}" type="video/mp4">
                  {{ __('Your browser does not support the video tag.') }}
                </video>
              </a>
              @endif
							<div class="post-content-entry">
								<h3><a href="">{{$blogTitle }}</a></h3>
								<div class="meta">
									<span>by <a href="">{{ app()->getLocale() == 'ar' ? $blog->admin->name : $blog->admin->name }}</a></span> <span>on <a href="#">{{$publishedDate }}</a></span>
								</div>
							</div>
						</div>
					</div>
          @endif
          @endforeach
				</div>
			</div>
		</div>
		<!-- End Blog Section -->	



		<!-- Start Footer Section -->
		  <footer id="footer" class="footer accent-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">UNI</span>
          </a>
          <p>Cras fermentum odio eu feugiat lide par naso tierra. Justo eget nada terra videa magna derita valies darta donna mare fermentum iaculis eu non diam phasellus.</p>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>A108 Adam Street</p>
          <p>New York, NY 535022</p>
          <p>United States</p>
          <p class="mt-4"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
          <p><strong>Email:</strong> <span>info@example.com</span></p>
        </div>

      </div>
    </div>

    

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>


  <!-- Vendor JS Files -->
  <script  src="{{ asset('../dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"> </script>
  <script  src="{{ asset('../dist/vendor/php-email-form/validate.js') }}"> </script>
  <script  src="{{ asset('../dist/vendor/aos/aos.js') }}"> </script>
  <script  src="{{ asset('../dist/vendor/glightbox/js/glightbox.min.js') }}" >  </script>
  <script  src="{{ asset('../dist/vendor/swiper/swiper-bundle.min.js') }}">  </script>
  <script  src="{{ asset('../dist/vendor/purecounter/purecounter_vanilla.js') }}">   </script>
  <script  src="{{ asset('../dist/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}">  </script> 
  <script  src="{{ asset('../dist/vendor/isotope-layout/isotope.pkgd.min.js') }}">   </script>
  

   <link href="{{ asset('../dist/js/bootstrap.bundle.min.js') }}" rel="stylesheet">
        <link href="{{ asset('../dist/js/tiny-slider.js') }}" rel="stylesheet">
        <link href="{{ asset('../dist/js/custom.js') }}" rel="stylesheet">
  <!-- Main JS File -->
  <script  src="{{ asset('../dist/js/main.js') }}">   </script> 

</body>

</html>