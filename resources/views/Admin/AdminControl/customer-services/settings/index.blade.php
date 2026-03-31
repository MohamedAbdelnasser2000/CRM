@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.sitedata') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-building me-2"></i>
                {{ __('settings.company_information') }}
            </h5>
            <div class="col-md-6 d-flex justify-content-md-end">
                <a href="{{ route('company-info.edit') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> {{ __('settings.edit_information') }}
                </a>
            </div>
        </div>
        @if(session('success'))
            <div class="card-body px-4 py-2">
                <div class="alert alert-success border-0 mb-0">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Info Sections -->
    <div class="row g-4">
        <!-- 🌐 Welcome Page -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-home text-primary me-2"></i>
                    <h6 class="mb-0">{{ __('settings.welcome_page') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.website_name') }} (EN):</strong></p>
                            <p class="text-muted">{{ \App\Models\Settings::get('webSiteName_En', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.website_name') }} (AR):</strong></p>
                            <p class="text-muted" dir="rtl">{{ \App\Models\Settings::get('webSiteName_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ❓ Why Choose Us -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-question-circle text-info me-2"></i>
                    <h6 class="mb-0">{{ __('settings.why_choose_us') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (EN):</strong></p>
                            <p class="text-muted">{{ \App\Models\Settings::get('WhyChooseUsTitel_En', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (AR):</strong></p>
                            <p class="text-muted" dir="rtl">{{ \App\Models\Settings::get('WhyChooseUsTitel_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 👁️ Our Vision -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-eye text-success me-2"></i>
                    <h6 class="mb-0">{{ __('settings.our_vision') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (EN):</strong></p>
                            <p class="text-muted">{{ \App\Models\Settings::get('ourvisionTitel_En', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (AR):</strong></p>
                            <p class="text-muted" dir="rtl">{{ \App\Models\Settings::get('ourvisionTitel_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🎯 Our Mission -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-bullseye text-warning me-2"></i>
                    <h6 class="mb-0">{{ __('settings.our_mission') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (EN):</strong></p>
                            <p class="text-muted">{{ \App\Models\Settings::get('ourmissionTitel_En', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (AR):</strong></p>
                            <p class="text-muted" dir="rtl">{{ \App\Models\Settings::get('ourmissionTitel_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ✍️ Blogs -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-blog text-danger me-2"></i>
                    <h6 class="mb-0">{{ __('settings.blogs') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (EN):</strong></p>
                            <p class="text-muted">{{ \App\Models\Settings::get('blogTitel_En', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>{{ __('settings.title') }} (AR):</strong></p>
                            <p class="text-muted" dir="rtl">{{ \App\Models\Settings::get('blogTitel_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 📞 Contact Us -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-headset text-primary me-2"></i>
                    <h6 class="mb-0">{{ __('settings.contact_us') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- EN -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">English</h6>
                            <p class="mb-2"><strong>{{ __('settings.title') }}:</strong> {{ \App\Models\Settings::get('ContactUsTitel_En', '—') }}</p>
                            <p class="mb-2"><strong>{{ __('settings.subtitle') }}:</strong> {{ \App\Models\Settings::get('ContactUsSubtitel_En', '—') }}</p>
                            <p class="mb-2"><strong>{{ __('settings.main_title') }}:</strong> {{ \App\Models\Settings::get('ContactUsMainTitel_En', '—') }}</p>
                            <p class="mb-0"><strong>{{ __('settings.main_subtitle') }}:</strong> {{ \App\Models\Settings::get('ContactUsMainSubtitel_En', '—') }}</p>
                        </div>
                        <!-- AR -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3" dir="rtl">العربية</h6>
                            <p class="mb-2" dir="rtl"><strong>{{ __('settings.title') }}:</strong> {{ \App\Models\Settings::get('ContactUsTitel_Ar', '—') }}</p>
                            <p class="mb-2" dir="rtl"><strong>{{ __('settings.subtitle') }}:</strong> {{ \App\Models\Settings::get('ContactUsSubtitel_Ar', '—') }}</p>
                            <p class="mb-2" dir="rtl"><strong>{{ __('settings.main_title') }}:</strong> {{ \App\Models\Settings::get('ContactUsMainTitel_Ar', '—') }}</p>
                            <p class="mb-0" dir="rtl"><strong>{{ __('settings.main_subtitle') }}:</strong> {{ \App\Models\Settings::get('ContactUsMainSubtitel_Ar', '—') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 📍 Contact Info -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-map-marker-alt text-secondary me-2"></i>
                    <h6 class="mb-0">{{ __('settings.contact_information') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-phone me-2 text-success"></i> <strong>{{ __('settings.phone1') }}:</strong> {{ \App\Models\Settings::get('phone1', '—') }}</p>
                            <p><i class="fas fa-phone me-2 text-success"></i> <strong>{{ __('settings.phone2') }}:</strong> {{ \App\Models\Settings::get('phone2', '—') }}</p>
                            <p><i class="fas fa-envelope me-2 text-info"></i> <strong>{{ __('settings.email') }}:</strong> {{ \App\Models\Settings::get('EmailAddress', '—') }}</p>
                            <p><i class="fas fa-map-pin me-2 text-secondary"></i> <strong>{{ __('settings.location') }} (EN):</strong> {{ \App\Models\Settings::get('Location', '—') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p dir="rtl"><i class="fas fa-map-pin me-2 text-secondary"></i> <strong>{{ __('settings.location_ar') }} (AR):</strong> {{ \App\Models\Settings::get('LocationAr', '—') }}</p>
                            <p>
                                <i class="fas fa-globe me-2 text-primary"></i>
                                <strong>{{ __('settings.map_location') }}:</strong><br>
                                @php($mapLink = \App\Models\Settings::get('maplocation'))
                                @if($mapLink)
                                    <a href="{{ $mapLink }}" target="_blank" class="text-primary">
                                        <i class="fas fa-external-link-alt me-1"></i> {{ __('عرض على الخريطة') }}
                                    </a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 📱 Social Media -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex align-items-center">
                    <i class="fas fa-share-alt text-info me-2"></i>
                    <h6 class="mb-0">{{ __('settings.social_media') }}</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p><i class="fab fa-facebook me-2 text-primary"></i> <strong>{{ __('settings.facebook') }}:</strong><br>
                                @php($fb = \App\Models\Settings::get('Facebooklink'))
                                @if($fb)
                                    <a href="{{ $fb }}" target="_blank" class="text-primary">{{ Str::limit($fb, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                            <p><i class="fab fa-linkedin me-2 text-info"></i> <strong>{{ __('settings.linkedin') }}:</strong><br>
                                @php($li = \App\Models\Settings::get('LinkedinLink'))
                                @if($li)
                                    <a href="{{ $li }}" target="_blank" class="text-info">{{ Str::limit($li, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                            <p><i class="fab fa-whatsapp me-2 text-success"></i> <strong>{{ __('settings.whatsapp') }}:</strong><br>
                                @php($wa = \App\Models\Settings::get('WhatsApplink'))
                                @if($wa)
                                    <a href="{{ $wa }}" target="_blank" class="text-success">{{ Str::limit($wa, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                            <p><i class="fab fa-instagram me-2 text-danger"></i> <strong>{{ __('settings.instagram') }}:</strong><br>
                                @php($ig = \App\Models\Settings::get('instegramApplink'))
                                @if($ig)
                                    <a href="{{ $ig }}" target="_blank" class="text-danger">{{ Str::limit($ig, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fab fa-twitter me-2 text-info"></i> <strong>{{ __('settings.twitter') }}:</strong><br>
                                @php($tw = \App\Models\Settings::get('Xlink'))
                                @if($tw)
                                    <a href="{{ $tw }}" target="_blank" class="text-info">{{ Str::limit($tw, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                            <p><i class="fab fa-tiktok me-2 text-black"></i> <strong>{{ __('settings.tiktok') }}:</strong><br>
                                @php($tt = \App\Models\Settings::get('TiktokLink'))
                                @if($tt)
                                    <a href="{{ $tt }}" target="_blank" class="text-black">{{ Str::limit($tt, 30) }}</a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="card shadow-sm mt-4">
        <div class="card-body text-center text-muted small">
            <i class="fas fa-clock me-1"></i>
            <strong>{{ __('settings.last_updated') }}:</strong>
{{ \App\Models\Settings::whereNotNull('updated_at')->max('updated_at') ? \Carbon\Carbon::parse(\App\Models\Settings::whereNotNull('updated_at')->max('updated_at'))->format('d/m/Y H:i') : '—' }}
        </div>
    </div>
</div>

@push('styles')
<style>
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
</style>
@endpush
@endsection