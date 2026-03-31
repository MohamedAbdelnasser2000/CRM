<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(app()->getLocale() == 'ar')
      <title>الصفحة الرئيسية - UNI | تصميم تيشرتات التخرج والاحتفالات الجامعية</title>
      <meta name="description" content="UNI شركة رائدة في تصميم التيشرتات والهدايا التذكارية لطلاب الاقسام رئيسية. نقدم تصاميم مبتكرة بجودة عالية وأسعار تنافسية لتخليد ذكرى التخرج.">
      <meta name="keywords" content="تيشرتات تخرج, هدايا جامعية, ملابس تخرج, تصميم تيشرتات, UNI, احتفالات التخرج, جامعة, طلاب جامعيين">
    @else
      <title>HomePage - UNI | Custom Graduation T-Shirts & category Celebration Designs</title>
      <meta name="description" content="UNI is a leading company in designing graduation t-shirts and category memorabilia. We create innovative designs with premium quality at competitive prices.">
      <meta name="keywords" content="graduation t-shirts, category gifts, graduation apparel, custom t-shirt design, UNI, graduation celebration, college, category students">
    @endif
    <link href="{{ asset('../dist/img/logo1.png') }}" rel="icon">
    <link href="{{ asset('../dist/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <!-- Preload critical resources --> 
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/fonts/iconic/css/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/animate111/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/animsition111/css/animsition.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/select2111/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/daterangepicker111/daterangepicker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/slick111/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/MagnificPopup111/magnific-popup.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/vendor/perfect-scrollbar111/perfect-scrollbar.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/css/util111.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('../dist/css/main111.css') }}"> 
    <link rel="preload" href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('../dist/css/main.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="{{ asset('../dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('../dist/css/main.css') }}" rel="stylesheet">
    </noscript>
    <link href="{{ asset('../dist/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('../dist/vendor/aos/aos.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('../dist/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('../dist/css/Shoping.css') }}" rel="stylesheet" media="print" onload="this.media='all'"> 
    <link href="{{ asset('../dist/css/shop.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('../dist/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('../dist/css/main.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style nonce="{{ app('csp-nonce') }}">

        
        @media (min-width: 576px) {
        .btn {
            padding: 12px 30px;
            font-size: 1rem;
        }
        
        .hero {
            padding: 6rem 0;
        }
        }

        @media (min-width: 768px) {
        [dir="ltr"] .hero {
            padding: calc(9rem - 30px) 0 4rem 0;
        }
        
        [dir="ltr"] .hero .hero-img-wrap img {
            max-width: 100%;
            left: 230px;
            top: -140px;
            margin-top: 30px;
        }
        
        [dir="rtl"] .hero {
            padding: calc(9rem - 30px) 0 4rem 0;
        }
        
        [dir="rtl"] .hero .hero-img-wrap img {
            max-width: 100%;
            right: 230px;
            left: auto;
            top: -140px;
            margin-top: 30px;
        }
        }

        @media (min-width: 992px) {
        [dir="ltr"] .hero {
            padding: 0rem 0;
        }
        
        [dir="ltr"] .hero .intro-excerpt {
            max-width: 100%;
        }
        
        [dir="ltr"] .hero .hero-img-wrap img {
            left: 153px;
            top: -10px;
            position: relative;
            right: -50px;
        }
        
        [dir="rtl"] .hero {
            padding: 0rem 0;
        }
        
        [dir="rtl"] .hero .intro-excerpt {
            max-width: 450px;
        }
        
        [dir="rtl"] .hero .hero-img-wrap img {
            right: 153px;
            left: auto;
            top: -10px;
            position: relative;
            left: -50px;
            right: auto;
        }
        
        .btn {
            padding: 5px 15px;
            font-size: 1.1rem;
        }
        }

        @media (min-width: 1200px) {
        [dir="ltr"] .hero .hero-img-wrap img {
            left: 119px;
            top: -10px;
            right: -50;
            height: 360px;
        }
        
        [dir="ltr"] .hero .hero-img-wrap:after {
            top: 68px;
            left: 356px;
            width: 280px;
        }
        
        [dir="rtl"] .hero .hero-img-wrap img {
            right: 119px;
            top: -10px;
            left: -50;
            height: 360px
        }
        
        [dir="rtl"] .hero .hero-img-wrap:after {
            top: 68px;
            right: 305px;
            left: auto;
            width: 280px;
        }
        
        .hero h1 {
            font-size: 2.8rem;
        }
        }

        @media (min-width: 1400px) {
        [dir="ltr"] .hero h1,
        [dir="rtl"] .hero h1 {
            font-size: 3.2rem;
        }
        
        .hero {
            padding: 8rem 0;
        }
        }

        @media (max-width: 767.98px) {
        body {
            font-size: 16px;
        }
        
        [dir="ltr"] .hero .hero-img-wrap img {
            max-width: 100%;
            position: relative;
            left: 15px;
            top: -140px;
        }
        
        [dir="rtl"] .hero .hero-img-wrap img {
            max-width: 100%;
            position: relative;
            right: 15px;
            left: auto;
            top: -140px;
        }
        
        .hero h1 {
            font-size: 2rem;
        }
        
        .product-section, 
        .why-choose-section,
        .we-help-section,
        .popular-product,
        .testimonial-section,
        .before-footer-section,
        .blog-section,
        .untree_co-section {
            padding: 3rem 0;
        }
        
        .btn {
            padding: 10px 25px;
            font-size: 0.9rem;
        }
        }

        @media (max-width: 575.98px) {
        .hero {
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .section-title {
            font-size: 1.5rem;
        }
        
        .btn {
            padding: 8px 20px;
            font-size: 0.8rem;
        }
        
        [dir="ltr"] .hero .hero-img-wrap img,
        [dir="rtl"] .hero .hero-img-wrap img {
            position: static;
            margin: -47px  auto;
            display: block;
            max-width: 50%;
            margin-top: 20px;
        }
        
        [dir="ltr"] .hero .hero-img-wrap:after,
        [dir="rtl"] .hero .hero-img-wrap:after {
            display: none;
        }
        }








        .accent { color: #f0a507 !important; }
        .custom-img-height { height: 500px; overflow: hidden; }
        .img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; } 
        :focus { outline: 3px solid #f0a507; outline-offset: 2px; }
        .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        [role="button"] { cursor: pointer; }
        .language-switcher { position: relative; display: inline-block; }
        .language-menu { display: none; position: absolute; background-color: white; min-width: 120px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); z-index: 1000; border-radius: 4px; overflow: hidden; right: 0; }
        .language-menu a { color: #333; padding: 12px 16px; text-decoration: none; display: block; transition: background-color 0.2s, color 0.2s; }
        .language-menu a:hover, .language-menu a:focus { background-color: #f0a507; color: white; }
        @media (hover: hover) and (pointer: fine) {
            .language-switcher:hover .language-menu { display: block; }
        }
        .current-language { display: flex; align-items: center; padding: 8px 12px; cursor: pointer; user-select: none; }
        .current-language::after { content: "▼"; font-size: 10px; margin-left: 5px; }
        #hero { display: flex; align-items: center; justify-content: center; padding: 0 15px; box-sizing: border-box; min-height: 70vh; }
        #hero .container { width: 100%; max-width: 1200px; display: flex; flex-wrap: wrap; align-items: center; gap: 2rem; }
        #hero img { max-width: 100%; height: auto; display: block; width: 100%; }
        .hero p { color: rgb(246, 214, 108) !important; font-weight: 800 !important; font-size: clamp(1.25rem, 4vw, 1.875rem); line-height: 1.4; margin: 0; }
        @media (max-width: 992px) {
            #hero { padding: 0 10px; flex-direction: column; text-align: center; }
            #hero .col-lg-6, #hero .col-lg-5 { flex: 1 1 100%; max-width: 100%; text-align: center; }
            .hero p { font-size: clamp(1.125rem, 5vw, 1.75rem); }
        }
        .object-fit-cover { object-fit: cover; }
        .section-slide { position: relative; overflow: hidden; padding-top: 67px; width: 100%; min-height: calc(100vh - 67px); }
        .logo img { max-width: 69%; max-height: 67px; height: auto; width: auto; }
        @media (max-width: 576px) {
            .custom-img-height { height: 300px; } 
            .logo img { max-width: 100%; max-height: 50px; }
            .language-switcher { font-size: 0.9rem; }
            .language-menu { min-width: 100px; }
        }
    </style>
</head>
<body class="index-page">
    <!-- Header Section -->
     <header id="header" class="header fixed-top" role="banner">
        <div class="branding d-flex align-items-center">
            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="{{ url('/') }}" class="logo d-flex align-items-center" aria-label="UNI Home">
                    <img src="{{ asset('storage/' . ($settings?->IconLogo ?? 'default-logo.jpg')) }}" alt="UNI Logo" width="120" height="40" loading="eager">
                </a>
                <nav id="navmenu" class="navmenu" role="navigation" aria-label="Main navigation">
                    <ul>
                        <li><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">{{ __('Header.Home') }}</a></li>
                        <li><a href="{{ url('/Blogs') }}" class="nav-link">{{ __('Header.Blogs') }}</a></li>
                        <li><a href="{{ url('/Shop') }}" class="nav-link" aria-current="page">{{ __('Header.Products') }}</a></li>
                        <li><a href="{{ url('/contact') }}" class="nav-link">{{ __('Header.ContactUs') }}</a></li>
                        <li class="nav-link">
                            @if(app()->getLocale() == 'ar')
                            <a href="{{ LaravelLocalization::getLocalizedURL('en') }}" hreflang="en">English</a>
                            @else
                            <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}" hreflang="ar">العربية</a>
                            @endif
                        </li>
                        <li class="position-relative">
                            <button class="btn btn-link p-0 border-0 bg-transparent" id="openCartModal" aria-label="{{ __('Cart.OpenCart') }}">
                                <i class="bi bi-cart-fill cart-icon-hover" aria-hidden="true"></i>
                                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $cartCount ?? 0 }}
                                </span>
                            </button>
                        </li>
                    </ul>
                    <button class="mobile-nav-toggle d-xl-none bi bi-list" aria-label="Toggle navigation" aria-expanded="false"></button>
                </nav>
            </div>
        </div>
    </header>
    <!-- نافذة السلة -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="cartModalLabel">{{ __('Cart.YourCart') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Cart.CloseModal') }}"></button>
                </div>
                <div class="modal-body cart-modal">
                    <div id="cart-items-container">
                        <div class="cart-empty text-center py-4">
                            <i class="bi bi-cart-x" style="font-size: 3rem;" aria-hidden="true"></i>
                            <p>{{ __('Cart.EmptyCart') }}</p>
                        </div>
                    </div>
                    <div class="cart-total d-flex justify-content-between mt-3">
                        <span>{{ __('Cart.Total') }}:</span>
                        <span id="cart-total-price" aria-live="polite">0.00 {{ __('ج.م') }}</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cart.ContinueShopping') }}</button>
                    <button type="button" class="btn btn-primary" id="checkout-btn">{{ __('Cart.Checkout') }}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- مودال تفاصيل المنتج -->
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productDetailModalLabel">{{ __('Products.ProductDetails') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Products.Close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="swiper product-detail-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="" alt="" class="img-fluid rounded mx-auto d-block" loading="lazy">
                                    </div>
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h3 id="detail-product-name"></h3>
                            <p id="detail-product-description"></p>
                            <p class="price" id="detail-product-price"></p>
                            <div class="mt-3">
                                <h6>{{ __('Products.AvailableSizes') }}</h6>
                                <div id="detail-product-sizes" class="d-flex flex-wrap gap-2"></div>
                            </div>
                            <div class="mt-3">
                                <h6>{{ __('Products.ProductAttributes') }}</h6>
                                <div id="detail-product-attributes" class="d-flex flex-column gap-1">
                                    <p class="text-muted small">{{ __('Products.NoAttributes') }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary add-to-cart-from-detail" disabled>
                                    <i class="bi bi-cart-plus me-1"></i> {{ __('Products.AddToCart') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal إتمام الطلب -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkoutModalLabel">{{ __('Checkout.CompleteYourOrder') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Checkout.Close') }}"></button>
                </div>
                <form id="checkoutForm">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">{{ __('Checkout.FirstName') }} *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">{{ __('Checkout.LastName') }} *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">{{ __('Checkout.Email') }} *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label for="phone" class="form-label">{{ __('Checkout.Phone') }} *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="col-12">
                                <label for="gender" class="form-label">{{ __('Checkout.Gender') }}</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="male">{{ __('Checkout.Male') }}</option>
                                    <option value="female">{{ __('Checkout.Female') }}</option>
                                    <option value="other">{{ __('Checkout.Other') }}</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="shipping_Streat_Name" class="form-label">{{ __('Checkout.StreetAddress') }} *</label>
                                <input type="text" class="form-control" id="shipping_Streat_Name" name="shipping_Streat_Name" required>
                            </div>
                            <div class="col-12">
                                <label for="shipping_District_Name" class="form-label">{{ __('Checkout.District') }}</label>
                                <input type="text" class="form-control" id="shipping_District_Name" name="shipping_District_Name">
                            </div>
                            <div class="col-12">
                                <label for="building" class="form-label">{{ __('Checkout.Building') }} *</label>
                                <input type="text" class="form-control" id="building" name="building" required>
                            </div>
                            <div class="col-12">
                                <label for="floor" class="form-label">{{ __('Checkout.Floor') }} *</label>
                                <input type="text" class="form-control" id="floor" name="floor" required>
                            </div>
                            <div class="col-12">
                                <label for="apartment" class="form-label">{{ __('Checkout.Apartment') }} *</label>
                                <input type="text" class="form-control" id="apartment" name="apartment" required>
                            </div>
                            <div class="col-12">
                                <label for="shipping_city" class="form-label">{{ __('Checkout.City') }} *</label>
                                <select class="form-select" id="shipping_city" name="shipping_city" required>
                                    <option value="">{{ __('Checkout.SelectCity') }}</option>
                                    <option value="القاهرة">القاهرة</option>
                                    <option value="الجيزة">الجيزة</option>
                                    <option value="الإسكندرية">الإسكندرية</option>
                                    <option value="الدقهلية">الدقهلية</option>
                                    <option value="البحر الأحمر">البحر الأحمر</option>
                                    <option value="البحيرة">البحيرة</option>
                                    <option value="الفيوم">الفيوم</option>
                                    <option value="الغربية">الغربية</option>
                                    <option value="الإسماعيلية">الإسماعيلية</option>
                                    <option value="المنوفية">المنوفية</option>
                                    <option value="المنيا">المنيا</option>
                                    <option value="أسوان">أسوان</option>
                                    <option value="أسيوط">أسيوط</option>
                                    <option value="بني سويف">بني سويف</option>
                                    <option value="بورسعيد">بورسعيد</option>
                                    <option value="دمياط">دمياط</option>
                                    <option value="السويس">السويس</option>
                                    <option value="شمال سيناء">شمال سيناء</option>
                                    <option value="جنوب سيناء">جنوب سيناء</option>
                                    <option value="قنا">قنا</option>
                                    <option value="الأقصر">الأقصر</option>
                                    <option value="الوادي الجديد">الوادي الجديد</option>
                                    <option value="مطروح">مطروح</option>
                                    <option value="كفر الشيخ">كفر الشيخ</option>
                                    <option value="سوهاج">سوهاج</option>
                                    <option value="القليوبية">القليوبية</option>
                                    <option value="الشرقية">الشرقية</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="payment_method" class="form-label">{{ __('Checkout.PaymentMethod') }} *</label>
                                <select class="form-select" id="payment_method" name="payment_method" required>
                                    <option value="">{{ __('Checkout.SelectPaymentMethod') }}</option>
                                    <option value="cash_on_delivery">{{ __('Checkout.CashOnDelivery') }}</option>
                                    <option value="bank_transfer">{{ __('Checkout.BankTransfer') }}</option>
                                    <option value="credit_card">{{ __('Checkout.CreditCard') }}</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="notes" class="form-label">{{ __('Checkout.Notes') }}</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded text-center">
                            <h6>{{ __('Checkout.OrderSummary') }}</h6>
                            <div class="mt-3">
                                <div id="order-summary-items" class="text-start"></div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>{{ __('Checkout.Total') }}:</strong>
                                    <span id="order-summary-total">0.00 ج.م</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Checkout.Cancel') }}</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> {{ __('Checkout.ConfirmOrder') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal التحقق من الطلب -->
    <div class="modal fade" id="checkOrderModal" tabindex="-1" aria-labelledby="checkOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkOrderModalLabel">{{ __('Products.CheckOrderState') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Checkout.Close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="orderNumberInput" class="form-label">{{ __('Products.EnterOrderNumber') }}</label>
                        <input type="text" class="form-control" id="orderNumberInput" placeholder="ORD-XXXXXXXX" required>
                        <div class="form-text">{{ __('Products.Example') }}: ORD-TEVXQW32</div>
                    </div>
                    <div id="orderResult" class="mt-4"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Checkout.Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="searchOrderBtn">{{ __('Products.Search') }}</button>
                </div>
            </div>
        </div>
    </div>
    <main id="main" class="main" role="main">
		 @php
            $HeadTitel = app()->getLocale() == 'ar' 
                ? ($category?->name_ar ?? __('Default Title'))
                : ($category?->name ?? __('Default Title'));
                
            $HeadSubTitel = app()->getLocale() == 'ar' 
                ? ($category?->description_ar ?? '')
                : ($category?->description ?? '');
        @endphp
		<!-- Start Hero Section -->
		    <div class="hero">
				<div class="container">
					<div class="row align-items-center">
                        <div class="col-lg-5 order-lg-1 order-2">
                            <div class="intro-excerpt">
                                <h1>{{$HeadTitel}}</h1>
                                <p class="mb-4">{{$HeadSubTitel}}</p>
                                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start">
                                    <a href="" class="btn btn-secondary me-2 mb-2">Shop Now</a>
                                    <a href="#products" class="btn btn-white-outline mb-2">Products</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 order-lg-2 order-1">
                            <div class="hero-img-wrap">
                                <img src="{{ asset('storage/categories/' . ($category?->image ?? 'default-blog-hero.jpg')) }}" 
                                    alt="{{ htmlspecialchars($category->name) }}" 
                                    loading="lazy">
                            </div>
                        </div>
				    </div>
				</div>
			</div>
		<!-- End Hero Section -->
         
        <!-- category Section -->
        <section id="clients" class="clients section" aria-label="Our category partners">
            
          <div class="container">
            <div class="swiper init-swiper" role="region" aria-label="category partners carousel">
              <script type="application/json" class="swiper-config" nonce="{{ app('csp-nonce') }}" defer>
                {
                  "speed": 800,
                  "autoplay": {
                    "delay": 2000,
                    "disableOnInteraction": false
                  },
                  "slidesPerView": "auto",
                  "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                  },
                  "breakpoints": {
                    "320": {
                      "slidesPerView": 2,
                      "spaceBetween": 40
                    },
                    "480": {
                      "slidesPerView": 3,
                      "spaceBetween": 60
                    },
                    "640": {
                      "slidesPerView": 4,
                      "spaceBetween": 80
                    },
                    "992": {
                      "slidesPerView": 6,
                      "spaceBetween": 120
                    }
                  }
                }
              </script>
              <div class="swiper-wrapper align-items-center">
                @foreach($category->subcategories as $subcategory)
                    <div class="swiper-slide">
                        <a href="{{ route('college.offerings', $subcategory->id) }}" class="stretched-link">
                            <img src="{{ asset('storage/subcategories/' . $subcategory->image) }}" 
                                class="img-fluid" 
                                alt="{{ $subcategory->name }}">
                        </a>
                    </div>
                @endforeach
              </div>
              <div class="swiper-pagination" aria-hidden="true"></div>
            </div>
          </div>
        </section>
        <!-- Product Section -->
        <section class="untree_co-section product-section before-footer-section" id="products" aria-labelledby="products-heading">
            <div class="row mb-5">
                <div class="col-md-12 text-center">
                    <h2 id="products-heading" class="section-title" style="padding-bottom: 10px;">{{ $category->name }}</h2>
                    <p class="lead">{{ $category->description }}</p>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    @forelse($souvenirs as $product)
                        @php
                            $productName = htmlspecialchars(
                                app()->getLocale() == 'ar' 
                                    ? ($product->name_ar ?? $product->name ?? __('Product'))
                                    : ($product->name ?? __('Product'))
                            );
                            $productImage = $product->image 
                                ?? ($product->images->first()?->image ?? 'default.png');
                            $hasMultipleSizes = $product->sizes?->isNotEmpty() ?? false;
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3 mb-4">
                            <div class="product-item d-flex flex-column" data-product-id="{{ $product->id }}">
                                <div class="product-image-container">
                                    <img 
                                        src="{{ asset('storage/products/' . $productImage) }}" 
                                        onerror="this.src='{{ asset('storage/products/default.png') }}'"
                                        class="img-fluid" 
                                        alt="{{ $productName }}" 
                                        width="300" 
                                        height="300"
                                        loading="lazy">
                                </div>
                                <div class="product-content d-flex flex-column flex-grow-1 p-3">
                                    <h3 class="h5">{{ $productName }}</h3>
                                    <p class="price">{{ number_format(max(0, ($product->price ?? 0) - ($product->discount_price ?? 0)), 2) }} ج.م</p>
                                    <div class="quantity-control mb-2 d-flex align-items-center">
                                        <button type="button" class="btn btn-outline-secondary btn-sm quantity-decrement" aria-label="{{ __('Products.DecreaseQuantity') }}">-</button>
                                        <input type="number" class="quantity-input form-control form-control-sm mx-1" min="1" value="1" aria-label="{{ __('Products.Quantity') }}">
                                        <button type="button" class="btn btn-outline-secondary btn-sm quantity-increment" aria-label="{{ __('Products.IncreaseQuantity') }}">+</button>
                                    </div>
                                    @if($hasMultipleSizes)
                                        <div class="size-selection mb-2">
                                            <div role="group" aria-label="{{ __('Products.SizeOptions') }}">
                                                @foreach($product->sizes as $size)
                                                    @php
                                                        $isOutOfStock = $size->quantity <= 0;
                                                        $isLowStock = $size->quantity > 0 && $size->quantity <= 5;
                                                        $sizeClass = $isOutOfStock ? 'out-of-stock' : ($isLowStock ? 'low-stock' : '');
                                                        $disabledAttr = $isOutOfStock ? 'disabled' : '';
                                                    @endphp
                                                    <input 
                                                        type="radio" 
                                                        id="size-{{ $product->id }}-{{ $size->id }}" 
                                                        class="size-radio visually-hidden" 
                                                        name="size-{{ $product->id }}" 
                                                        value="{{ $size->id }}" 
                                                        data-size-name="{{ $size->size }}" 
                                                        data-quantity="{{ $size->quantity }}" 
                                                        {{ $disabledAttr }}>
                                                    <label 
                                                        for="size-{{ $product->id }}-{{ $size->id }}" 
                                                        class="size-label-option {{ $sizeClass }} d-inline-block px-2 py-1 mb-1 me-1 rounded" 
                                                        aria-disabled="{{ $isOutOfStock ? 'true' : 'false' }}">
                                                        {{ $size->size }} 
                                                        @if($isLowStock) ({{ __('Products.LowStock') }}) 
                                                        @elseif($isOutOfStock) ({{ __('Products.OutOfStock') }}) @endif
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="error-message size-error text-danger small mt-1" style="display: none;">{{ __('Products.PleaseSelectSize') }}</div>
                                        </div>
                                    @endif
                                    <div class="action-buttons mt-auto d-flex gap-2">
                                        <button class="btn btn-primary add-to-cart-single flex-fill" data-has-sizes="{{ $hasMultipleSizes ? 'true' : 'false' }}" aria-label="{{ __('Products.AddToCart') }}">
                                            <i class="bi bi-cart-plus" aria-hidden="true"></i>
                                        </button>
                                        <!-- ✅ تم إزالة جميع data-* attributes عدا data-product-id -->
                                        <button class="btn btn-info view-product-details flex-fill" 
                                                aria-label="{{ __('Products.ViewDetails') }}"
                                                data-product-id="{{ $product->id }}">
                                            <i class="bi bi-eye-fill" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <h4>{{ __('Products.NoProductsAvailable') }}</h4>
                            <p>{{ __('Products.ComeBackLater') }}</p>
                        </div>
                    @endforelse
                </div> 
            </div>
        </section> 
        
        <footer id="footer" class="footer accent-background" role="contentinfo">
            @php
                $FooterMainTitel = app()->getLocale() == 'ar' 
                    ? ($settings?->WelcomePageTitel_Ar ?? '')
                    : ($settings?->WelcomePageTitel_En ?? '');
                $FooterSubtitel = app()->getLocale() == 'ar' 
                    ? ($settings?->WelcomePageSubtitel_Ar ?? '')
                    : ($settings?->WelcomePageSubtitel_En ?? '');
                $FooterLocation = app()->getLocale() == 'ar' 
                    ? ($settings?->LocationAr ?? '')
                    : ($settings?->Location ?? '');
            @endphp
            <div class="container footer-top">
                <div class="row gy-4">
                    <div class="col-lg-5 col-md-12 footer-about">
                        <a href="" class="logo d-flex align-items-center">
                        <img src="{{ asset('storage/' . ($settings?->IconLogo ?? 'default-logo.jpg')) }}" 
                            alt="{{ htmlspecialchars($settings?->CompanyName ?? 'Company') }} logo" 
                            class="footer-logo"
                            loading="lazy">
                        </a> 
                        <p>{{ $FooterMainTitel }}</p>
                        <p>{{ $FooterSubtitel }}</p>
                        <div class="social-links d-flex mt-4">
                            @if($settings->EmailAddress)
                                <a href="mailto:{{ $settings->EmailAddress }}" aria-label="Email">
                                    <i class="bi bi-envelope" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->Facebooklink)
                                <a href="{{ $settings->Facebooklink }}" aria-label="Facebook">
                                    <i class="bi bi-facebook" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->LinkedinLink)
                                <a href="{{ $settings->LinkedinLink }}" aria-label="LinkedIn">
                                    <i class="bi bi-linkedin" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->WhatsApplink)
                                <a href="{{ $settings->WhatsApplink }}" target="_blank" aria-label="Whatsapp">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->Xlink)
                                <a href="{{ $settings->Xlink }}" aria-label="Twitter">
                                    <i class="bi bi-twitter-x" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->TiktokLink)
                                <a href="{{ $settings->TiktokLink }}" aria-label="Tiktok" target="_blank">
                                    <i class="bi bi-tiktok" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if($settings->maplocation)
                                <a href="{{ $settings->maplocation }}" aria-label="Location" target="_blank">
                                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-2 col-6 footer-links">
                        <h4>Useful Links</h4>
                        <ul>
                        <li><a href="">Home</a></li>
                        <li><a href="/Blogs">Blogs</a></li>
                        <li><a href="/Shop">Shop</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                        </ul>
                    </div> 
                    <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                        <h4>Contact Us</h4> 
                        <p>{{$FooterLocation}}</p>      
                        <p class="mt-4">
                            <strong>Phone:</strong>
                            <span>
                                <a href="tel:+20{{ $settings->phone1 }}">+20 {{ $settings->phone1 }}</a>
                            </span>
                        </p>

                        <p class="mt-4">
                            <strong>Phone:</strong>
                            <span>
                                <a href="tel:+20{{ $settings->phone2 }}">+20 {{ $settings->phone2 }}</a>
                            </span>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <span>
                                <a href="mailto:{{ $settings->EmailAddress }}">{{ $settings->EmailAddress }}</a>
                            </span>
                        </p>


                    </div>
                </div>
            </div>
        </footer>
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Scroll to top">
            <i class="bi bi-arrow-up-short" aria-hidden="true"></i>
        </a>
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;"></div>
    </main>
        <!-- ✅ تحميل المكتبات بالترتيب الصحيح -->
    <script>
        function loadScript(src, integrity, crossorigin) {
            return new Promise(function(resolve, reject) {
                var script = document.createElement('script');
                script.src = src;
                if (integrity) script.integrity = integrity;
                if (crossorigin) script.crossOrigin = crossorigin;
                script.onload = resolve;
                script.onerror = reject;
                document.body.appendChild(script);
            });
        }
    </script>
    <script>
        let cart = JSON.parse(localStorage.getItem('uni_cart')) || [];
        function showToast(msg, type='info') {
            const container = document.querySelector('.toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} mb-2`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.innerHTML = `<div class="d-flex"><div class="toast-body">${msg}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
            container.appendChild(toast);
            new bootstrap.Toast(toast, {autohide:true, delay:2000}).show();
            toast.addEventListener('hidden.bs.toast', ()=> toast.remove());
        }
        function updateCartCount() {
            const total = cart.reduce((sum, item)=> sum + item.quantity, 0);
            const countElement = document.getElementById('cart-count');
            if (countElement) {
                countElement.textContent = total;
                countElement.setAttribute('aria-label', `${total} items in cart`);
            }
        }
        function displayCartItems() {
            const container = document.getElementById('cart-items-container');
            if (!container) return;
            if(cart.length===0){
                container.innerHTML = '<div class="text-center py-4">' + 
                    (document.documentElement.lang === 'ar' ? 'سلة التسوق فارغة' : 'Your cart is empty') + 
                    '</div>';
                const totalPriceElement = document.getElementById('cart-total-price');
                if (totalPriceElement) {
                    totalPriceElement.textContent = '0.00 ج.م';
                }
                return;
            }
            let total = 0;
            let html = '<table class="table table-bordered"><thead><tr><th>صورة</th><th>المنتج</th><th>الحجم</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th><th>حذف</th></tr></thead><tbody>';
            cart.forEach((item,index)=>{
                // ✅ تأكد من أن الصورة تستخدم المسار الكامل الصحيح
                const filename = item.productImage.split('/').pop();
                const fixedImageUrl = '/storage/app/public/products/' + filename;
                const itemTotal = item.productPrice * item.quantity;
                total+=itemTotal;
                html+=`<tr>
                    <td><img src="${fixedImageUrl}" alt="${item.productName}" style="max-width:80px;"></td>
                    <td>${item.productName}</td>
                    <td>${item.sizeName || (document.documentElement.lang === 'ar' ? 'الافتراضي' : 'Default')}</td>
                    <td>${item.quantity}</td> 
                    <td>${parseFloat(item.productPrice).toFixed(2)}</td>
                    <td>${itemTotal.toFixed(2)}</td>
                    <td><button class="btn btn-sm btn-danger remove-cart-item" data-index="${index}" aria-label="Remove ${item.productName} from cart"><i class="bi bi-cart-dash" aria-hidden="true"></i></button></td>
                </tr>`;
            });
            html+='</tbody></table>';
            container.innerHTML = html;
            const totalPriceElement = document.getElementById('cart-total-price');
            if (totalPriceElement) {
                totalPriceElement.textContent = total.toFixed(2) + ' ج.م';
            }
            document.querySelectorAll('.remove-cart-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    const itemName = cart[index]?.productName || 'item';
                    cart.splice(index, 1);
                    saveCart();
                    showToast(`تم حذف ${itemName} من السلة`, 'info');
                });
            });
        }
        function saveCart() {
            localStorage.setItem('uni_cart', JSON.stringify(cart));
            updateCartCount();
            displayCartItems();
        }
        function initializeProductModals() {
            const openCartModalBtn = document.getElementById('openCartModal');
            if (openCartModalBtn) {
                openCartModalBtn.addEventListener('click', ()=>{
                    displayCartItems();
                    const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
                    cartModal.show();
                });
            }
            document.querySelectorAll('.quantity-increment').forEach(btn=>{
                btn.addEventListener('click',()=>{
                    const input = btn.closest('.quantity-control').querySelector('.quantity-input');
                    if (input) {
                        input.value = parseInt(input.value)+1;
                    }
                });
            });
            document.querySelectorAll('.quantity-decrement').forEach(btn=>{
                btn.addEventListener('click',()=>{
                    const input = btn.closest('.quantity-control').querySelector('.quantity-input');
                    if (input && parseInt(input.value)>1) {
                        input.value = parseInt(input.value)-1;
                    }
                });
            });
            document.querySelectorAll('.size-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    const errorElement = this.closest('.size-selection').querySelector('.size-error');
                    if (errorElement) errorElement.style.display = 'none';
                });
            });
            const checkoutBtn = document.getElementById('checkout-btn');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function() {
                    this.blur();
                    openCheckoutModal();
                    const cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                    if (cartModal) cartModal.hide();
                });
            }
            const checkoutModal = document.getElementById('checkoutModal');
            if (checkoutModal) {
                const categorySelect = checkoutModal.querySelector('#categories_id');
                const subcategorySelect = checkoutModal.querySelector('#subcategories_id');
                if (categorySelect && subcategorySelect) {
                    const allsubcategoryOptions = Array.from(subcategorySelect.querySelectorAll('option')).map(option => option.cloneNode(true));
                    categorySelect.addEventListener('change', function() {
                        const selectedcategoryId = this.value;
                        subcategorySelect.innerHTML = `<option value="">${document.documentElement.lang === 'ar' ? 'اختر الكلية' : 'Select subcategory'}</option>`;
                        if (selectedcategoryId) {
                            allsubcategoryOptions.forEach(option => {
                                if (option.dataset.categoryId == selectedcategoryId) {
                                    subcategorySelect.appendChild(option.cloneNode(true));
                                }
                            });
                        } else {
                            allsubcategoryOptions.forEach(option => {
                                if (option.value) {
                                    subcategorySelect.appendChild(option.cloneNode(true));
                                }
                            });
                        }
                    });
                }
            }
            const productDetailModalElement = document.getElementById('productDetailModal');
            if (!productDetailModalElement) return;
            const productDetailModal = new bootstrap.Modal(productDetailModalElement);
            document.querySelectorAll('.view-product-details').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const productId = this.dataset.productId;
                    const modalElement = document.getElementById('productDetailModal');
                    const modal = new bootstrap.Modal(modalElement);
                    try {
                        const response = await fetch(`/products/${productId}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                            }
                        });
                        if (!response.ok) throw new Error('Product not found');
                        const product = await response.json();
                        document.getElementById('detail-product-name').textContent = product.name;
                        document.getElementById('detail-product-description').textContent = 
                            product.description || (document.documentElement.lang === 'ar' ? 'لا يوجد وصف' : 'No description');
                        document.getElementById('detail-product-price').textContent = product.price + ' ج.م';
                        const swiperWrapper = modalElement.querySelector('.swiper-wrapper');
                        swiperWrapper.innerHTML = '';
                        (product.images.length ? product.images : ['default.png']).forEach(url => {
                            // ✅ بناء المسار الصحيح دائمًا
                            const filename = url.split('/').pop();
                            const fixedUrl = '/storage/app/public/products/' + filename;
                            const slide = document.createElement('div');
                            slide.className = 'swiper-slide';
                            slide.innerHTML = `<img src="${fixedUrl}" alt="${product.name}" class="img-fluid rounded mx-auto d-block" loading="lazy">`;
                            swiperWrapper.appendChild(slide);
                        });
                        if (window.currentProductSwiper) window.currentProductSwiper.destroy(true, true);
                        const swiperContainer = modalElement.querySelector('.product-detail-swiper');
                        window.currentProductSwiper = new Swiper(swiperContainer, {
                            loop: true,
                            pagination: { el: '.swiper-pagination', clickable: true },
                            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        });
                        const sizesContainer = document.getElementById('detail-product-sizes');
                        const addToCartBtn = modalElement.querySelector('.add-to-cart-from-detail');
                        sizesContainer.innerHTML = '';
                        addToCartBtn.disabled = true;
                        if (product.sizes && product.sizes.length > 0) {
                            let hasAvailable = false;
                            product.sizes.forEach(size => {
                                if (!size.is_out_of_stock) hasAvailable = true;
                                const badge = document.createElement('span');
                                badge.className = `badge ${size.is_out_of_stock ? 'bg-secondary' : (size.is_low_stock ? 'bg-warning text-dark' : 'bg-info')} me-1 mb-1`;
                                badge.textContent = size.size;
                                if (size.is_out_of_stock) badge.textContent += ` (${document.documentElement.lang === 'ar' ? 'غير متوفر' : 'Out of stock'})`;
                                else if (size.is_low_stock) badge.textContent += ` (${document.documentElement.lang === 'ar' ? 'كمية محدودة' : 'Low stock'})`;
                                sizesContainer.appendChild(badge);
                            });
                            if (hasAvailable) addToCartBtn.disabled = false;
                        } else {
                            sizesContainer.innerHTML = '<span class="text-muted">' + 
                                (document.documentElement.lang === 'ar' ? 'لا توجد مقاسات' : 'No sizes') + 
                                '</span>';
                            addToCartBtn.disabled = false;
                        }
                        const attrsContainer = document.getElementById('detail-product-attributes');
                        if (product.attributes && product.attributes.length > 0) {
                            attrsContainer.innerHTML = '';
                            product.attributes.forEach(attr => {
                                const row = document.createElement('div');
                                row.className = 'd-flex justify-content-between';
                                row.innerHTML = `<span class="fw-bold">${attr.key}:</span> <span>${attr.value}</span>`;
                                attrsContainer.appendChild(row);
                            });
                        } else {
                            attrsContainer.innerHTML = `<p class="text-muted small">${document.documentElement.lang === 'ar' ? 'لا توجد خصائص' : 'No attributes'}</p>`;
                        }
                        if (addToCartBtn) {
                            addToCartBtn.onclick = () => {
                                const originalBtn = document.querySelector(`.product-item[data-product-id="${productId}"] .add-to-cart-single`);
                                if (originalBtn) originalBtn.click();
                                modal.hide();
                            };
                        }
                        modal.show();
                    } catch (err) {
                        console.error(err);
                        showToast(document.documentElement.lang === 'ar' ? 'فشل تحميل بيانات المنتج' : 'Failed to load product', 'danger');
                    }
                });
            });
        }
        function openCheckoutModal() {
            const cart = JSON.parse(localStorage.getItem('uni_cart')) || [];
            if (cart.length === 0) {
                showToast(document.documentElement.lang === 'ar' ? 'سلة التسوق فارغة' : 'Your cart is empty', 'warning');
                return;
            }
            let total = 0;
            let summaryHtml = '';
            cart.forEach(item => {
                const itemTotal = item.productPrice * item.quantity;
                total += itemTotal;
                summaryHtml += `<div class="d-flex justify-content-between mb-1"><span>${item.productName} ${item.sizeName ? '(' + item.sizeName + ')' : ''} x ${item.quantity}</span><span>${itemTotal.toFixed(2)} ج.م</span></div>`;
            });
            const summaryItemsElement = document.getElementById('order-summary-items');
            const summaryTotalElement = document.getElementById('order-summary-total');
            if (summaryItemsElement) summaryItemsElement.innerHTML = summaryHtml;
            if (summaryTotalElement) summaryTotalElement.textContent = total.toFixed(2) + ' ج.م';
            const checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
            checkoutModal.show();
        }
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            document.querySelectorAll('.add-to-cart-single').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const productItem = this.closest('.product-item');
                    if (!productItem) return;
                    const productId = productItem.dataset.productId;
                    const quantityInput = productItem.querySelector('.quantity-input');
                    let quantity = parseInt(quantityInput?.value) || 1;
                    const hasSizes = this.dataset.hasSizes === 'true';
                    let sizeId = null;
                    if (hasSizes) {
                        const selected = productItem.querySelector('.size-radio:checked');
                        if (!selected) {
                            const error = productItem.querySelector('.size-error');
                            if (error) {
                                error.style.display = 'block';
                                error.focus();
                            }
                            return;
                        }
                        sizeId = selected.value;
                        const maxQty = parseInt(selected.dataset.quantity);
                        if (quantity > maxQty) {
                            showToast(`الكمية المطلوبة غير متاحة. المتاح: ${maxQty}`, 'danger');
                            return;
                        }
                    }
                    const priceRes = await fetch(`/products/${productId}`);
                    const productData = await priceRes.json();
                    const productPrice = (productData.discount_price != null) 
                        ? productData.discount_price 
                        : (productData.price != null ? productData.price : 0);
                    const productName = productData.name || 'Product';
                    let productImage = productData.images[0] || 'default.png';
                    // ✅ بناء المسار الصحيح دائمًا
                    const filename = productImage.split('/').pop();
                    const fixedProductImage = '/storage/app/public/products/' + filename;

                    const existingIndex = cart.findIndex(item => item.productId == productId && item.sizeId == sizeId);
                    if (existingIndex >= 0) {
                        cart[existingIndex].quantity += quantity;
                    } else {
                        cart.push({
                            productId,
                            productName: productName,
                            productImage: fixedProductImage,
                            productPrice: productPrice,
                            quantity: quantity || 1,
                            sizeId: sizeId || null,
                            sizeName: sizeId ? productData.sizes.find(s => s.id == sizeId)?.size : null
                        });
                    }
                    saveCart();
                    showToast('تمت إضافة المنتج للسلة', 'success');
                });
            });
        });
        window.addEventListener('load', function() {
            loadScript("{{ asset('../dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}")
                .then(function() {
                    console.log('✅ Bootstrap loaded, initializing modals...');
                    initializeProductModals();
                    const checkoutForm = document.getElementById('checkoutForm');
                    if (checkoutForm) {
                        checkoutForm.addEventListener('submit', async function(e) {
                            e.preventDefault();
                            const paymentMethod = document.getElementById('payment_method').value;
                            if (paymentMethod === 'credit_card') {
                                let cart = JSON.parse(localStorage.getItem('uni_cart')) || [];
                                if (cart.length === 0) {
                                    showToast(document.documentElement.lang === 'ar' ? 'سلة التسوق فارغة' : 'Your cart is empty', 'warning');
                                    return;
                                }
                                const formData = new FormData(this);
                                const customerData = {};
                                for (let [key, value] of formData.entries()) {
                                    customerData[key] = value;
                                }
                                const products = cart.map(item => ({
                                    id: item.productId,
                                    quantity: item.quantity,
                                    size_id: item.sizeId || null
                                }));
                                const payload = { customer: customerData, products: products };
                                try {
                                    const response = await fetch("/paymob/start", {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                        },
                                        body: JSON.stringify(payload)
                                    });
                                    const result = await response.json();
                                    if (result.url) {
                                        window.location.href = result.url;
                                    } else {
                                        showToast(result.message || 'فشل بدء عملية الدفع', 'danger');
                                    }
                                } catch (error) {
                                    console.error('Error:', error);
                                    showToast('فشل الاتصال بخادم الدفع', 'danger');
                                }
                                return;
                            }
                            let cart = JSON.parse(localStorage.getItem('uni_cart')) || [];
                            const customerData = {};
                            for (let [key, value] of new FormData(this).entries()) {
                                customerData[key] = value;
                            }
                            const products = cart.map(item => ({
                                id: item.productId,
                                quantity: item.quantity,
                                price: item.productPrice,
                                size_id: item.sizeId || null
                            }));
                            const payload = { ...customerData, products: products };
                            try {
                                const response = await fetch("{{ route('order.quick.multi') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    },
                                    body: JSON.stringify(payload)
                                });
                                const result = await response.json();
                                if (result.success) {
                                    showToast(`تم إنشاء الطلب بنجاح! رقم الطلب: ${result.order_number}`, 'success');
                                    cart = [];
                                    localStorage.setItem('uni_cart', JSON.stringify(cart));
                                    updateCartCount();
                                    displayCartItems();
                                    const confirmButton = this.querySelector('button[type="submit"]');
                                    if (confirmButton) {
                                        confirmButton.disabled = true;
                                        confirmButton.textContent = document.documentElement.lang === 'ar' ? 'تم الإرسال' : 'Submitted';
                                    }
                                    const checkoutModal = bootstrap.Modal.getInstance(document.getElementById('checkoutModal'));
                                    if (checkoutModal) checkoutModal.hide();
                                    setTimeout(function() { window.location.href = "{{ url('/') }}"; }, 2000);
                                } else {
                                    showToast(result.message || 'حدث خطأ أثناء معالجة الطلب', 'danger');
                                }
                            } catch (error) {
                                console.error('Error:', error);
                                showToast('حدث خطأ في الاتصال بالخادم', 'danger');
                            }
                        });
                    }
                    return Promise.all([
                        loadScript("{{ asset('../dist/vendor/aos/aos.js') }}"),
                        loadScript("{{ asset('../dist/vendor/glightbox/js/glightbox.min.js') }}"),
                        loadScript("{{ asset('../dist/vendor/purecounter/purecounter_vanilla.js') }}"),
                        loadScript("{{ asset('../dist/vendor/swiper/swiper-bundle.min.js') }}"),
                        loadScript("{{ asset('../dist/vendor/isotope-layout/isotope.pkgd.min.js') }}")
                    ]);
                })
                .then(function() {
                    if (typeof AOS !== 'undefined') AOS.init();
                    if (typeof GLightbox !== 'undefined') GLightbox();
                    const lazyImages = [].slice.call(document.querySelectorAll('img.lazy'));
                    if ('IntersectionObserver' in window) {
                        let lazyImageObserver = new IntersectionObserver(function(entries, observer) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    let lazyImage = entry.target;
                                    lazyImage.src = lazyImage.dataset.src;
                                    lazyImage.classList.remove('lazy');
                                    lazyImageObserver.unobserve(lazyImage);
                                }
                            });
                        });
                        lazyImages.forEach(function(lazyImage) {
                            lazyImageObserver.observe(lazyImage);
                        });
                    } else {
                        lazyImages.forEach(function(lazyImage) {
                            lazyImage.src = lazyImage.dataset.src;
                            lazyImage.classList.remove('lazy');
                        });
                    }
                })
                .catch(function(error) {
                    console.error('❌ Script loading failed:', error);
                });
        });
        const searchBtn = document.getElementById('searchOrderBtn');
        const orderInput = document.getElementById('orderNumberInput');
        const resultContainer = document.getElementById('orderResult');
        if (searchBtn && orderInput && resultContainer) {
            searchBtn.addEventListener('click', async function() {
                const orderNumber = orderInput.value.trim();
                if (!orderNumber) {
                    showToast('{{ __("Products.EnterOrderNumber") }}', 'warning');
                    return;
                }
                try {
                    const response = await fetch(`/api/orders/check/${encodeURIComponent(orderNumber)}`, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        }
                    });
                    const result = await response.json();
                    if (result.success && result.order) {
                        let statusText = result.order.status;
                        const statusMap = {
                            'pending': '{{ __("Products.Pending") }}',
                            'processing': '{{ __("Products.Processing") }}',
                            'shipped': '{{ __("Products.Shipped") }}',
                            'delivered': '{{ __("Products.Delivered") }}',
                            'cancelled': '{{ __("Products.Cancelled") }}'
                        };
                        if (statusMap[result.order.status]) {
                            statusText = statusMap[result.order.status];
                        }
                        let itemsHtml = '';
                        if (result.order.items && result.order.items.length > 0) {
                            itemsHtml = `<h6 class="mt-4">{{ __("Products.OrderItems") }}</h6><div class="table-responsive"><table class="table table-sm table-bordered"><thead class="table-light"><tr><th>{{ __("Products.ProductName") }}</th><th>{{ __("Products.Quantity") }}</th><th>{{ __("Products.UnitPrice") }}</th><th>{{ __("Products.Total") }}</th></tr></thead><tbody>${result.order.items.map(item => `<tr><td>${item.product_name}</td><td>${item.quantity}</td><td>${item.price} ج.م</td><td>${item.total} ج.م</td></tr>`).join('')}</tbody></table></div>`;
                        } else {
                            itemsHtml = `<p class="mt-3 text-muted">{{ __("Products.NoItemsFound") }}</p>`;
                        }
                        resultContainer.innerHTML = `<div class="alert alert-info"><h6><i class="bi bi-info-circle-fill"></i> {{ __("Products.OrderDetails") }}</h6><hr><p><strong>{{ __("Products.OrderNumber") }}:</strong> ${result.order.order_number}</p><p><strong>{{ __("Products.CustomerName") }}:</strong> ${result.order.customer_name}</p><p><strong>{{ __("Products.OrderStatus") }}:</strong> <span class="badge bg-${result.order.status === 'delivered' ? 'success' : result.order.status === 'shipped' ? 'primary' : result.order.status === 'processing' ? 'warning' : result.order.status === 'pending' ? 'secondary' : 'danger'}">${statusText}</span></p><p><strong>{{ __("Products.OrderTotal") }}:</strong> ${result.order.total_price} ج.م</p><p><strong>{{ __("Products.OrderDate") }}:</strong> ${new Date(result.order.created_at).toLocaleDateString('ar-EG')}</p></div>${itemsHtml}`;
                    } else {
                        resultContainer.innerHTML = `<div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> {{ __("Products.OrderNotFound") }}</div>`;
                    }
                } catch (error) {
                    console.error('Error checking order:', error);
                    showToast('{{ __("Products.ErrorCheckingOrder") }}', 'danger');
                }
            });
        }
    </script>
    <script src="{{ asset('../dist/js/main.js') }}" defer nonce="{{ app('csp-nonce') }}"></script>
    <script nonce="{{ app('csp-nonce') }}">window.csrfToken = "{{ csrf_token() }}";</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" integrity="sha384-3gT/vsepWkfz/ff7PpWNUeMzeWoH3cDhm/A8jM7ouoAK0/fP/9bcHHR5kHq2nf+e" crossorigin="anonymous" async nonce="{{ app('csp-nonce') }}"></script>
    <script src="{{ asset('../dist/vendor/aos/aos.js') }}" nonce="{{ app('csp-nonce') }}"></script>
    <script src="{{ asset('../dist/vendor/glightbox/js/glightbox.min.js') }}" nonce="{{ app('csp-nonce') }}"></script>
    <script src="{{ asset('../dist/vendor/swiper/swiper-bundle.min.js') }}" nonce="{{ app('csp-nonce') }}"></script>
    <script nonce="{{ app('csp-nonce') }}">
        document.addEventListener('DOMContentLoaded', function() {
            if (window.AOS) AOS.init({ duration: 1000, easing: 'ease-in-out', once: true });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && document.activeElement.hasAttribute('role') && document.activeElement.getAttribute('role') === 'button') {
                    document.activeElement.click();
                }
                if (e.key === 'Escape' && document.getElementById('navmenu').classList.contains('mobile-nav-active')) {
                    document.getElementById('mobile-nav-toggle').click();
                }
            });
            window.addEventListener('error', function(e) {
                if (e.message && e.message.includes('Could not establish connection')) {
                    console.warn('Extension connection error suppressed:', e.error);
                    e.preventDefault();
                }
            });
        });
    </script>
    <script src="{{ asset('../dist/vendor/jquery111/jquery-3.2.1.min.js') }}"></script>
    <script>
        $(".js-select2").each(function(){
            $(this).select2({ minimumResultsForSearch: 20, dropdownParent: $(this).next('.dropDownSelect2') });
        })
    </script>
    <script src="{{ asset('../dist/vendor/slick111/slick.min.js') }}"></script>
    <script src="{{ asset('../dist/js/slick-custom111.js') }}"></script> 
</body>
</html>