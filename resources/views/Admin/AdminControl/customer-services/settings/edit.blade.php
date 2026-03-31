@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('company-info.index') }}">{{ __('Admin.sitedata') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('admin.settings') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        {{ __('admin.settings') }}
                    </h5>
                    <a href="{{ route('company-info.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('Admin.BackToList') }}
                    </a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-circle fa-lg me-2 mt-1"></i>
                                <div>
                                    <strong>{{ __('تنبيه!') }}</strong>
                                    <ul class="mb-0 mt-2 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('company-info.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- 🌐 Welcome Page -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-home text-primary me-2"></i>
                                <h6 class="mb-0">{{ __('settings.welcome_page') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="webSiteName_En" name="webSiteName_En"
                                                value="{{ old('webSiteName_En', \App\Models\Settings::get('webSiteName_En')) }}">
                                            <label for="webSiteName_En">{{ __('settings.website_name') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="webSiteName_Ar" name="webSiteName_Ar"
                                                value="{{ old('webSiteName_Ar', \App\Models\Settings::get('webSiteName_Ar')) }}" dir="rtl">
                                            <label for="webSiteName_Ar">{{ __('settings.website_name') }} (AR)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('settings.logo') }}</label>
                                        <input type="file" class="form-control" name="webSiteLogo" id="webSiteLogoInput">
                                        @php($webSiteLogo = \App\Models\Settings::get('webSiteLogo'))
                                        @if($webSiteLogo)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/'.$webSiteLogo) }}"
                                                     alt="Logo" class="img-thumbnail" width="100">
                                            </div>
                                        @endif
                                        <img id="webSiteLogoPreview" src="#" class="img-thumbnail mt-2 d-none" width="100">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('settings.nav_logo') }}</label>
                                        <input type="file" class="form-control" name="navwebSiteLogo" id="navLogoInput">
                                        @php($navwebSiteLogo = \App\Models\Settings::get('navwebSiteLogo'))
                                        @if($navwebSiteLogo)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/'.$navwebSiteLogo) }}"
                                                     alt="Nav Logo" class="img-thumbnail" width="100">
                                            </div>
                                        @endif
                                        <img id="navLogoPreview" src="#" class="img-thumbnail mt-2 d-none" width="100">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ❓ Why Choose Us -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-question-circle text-info me-2"></i>
                                <h6 class="mb-0">{{ __('settings.why_choose_us') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="WhyChooseUsTitel_En" name="WhyChooseUsTitel_En"
                                                value="{{ old('WhyChooseUsTitel_En', \App\Models\Settings::get('WhyChooseUsTitel_En')) }}">
                                            <label for="WhyChooseUsTitel_En">{{ __('settings.title') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="WhyChooseUsTitel_Ar" name="WhyChooseUsTitel_Ar"
                                                value="{{ old('WhyChooseUsTitel_Ar', \App\Models\Settings::get('WhyChooseUsTitel_Ar')) }}" dir="rtl">
                                            <label for="WhyChooseUsTitel_Ar">{{ __('settings.title') }} (AR)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('settings.image') }}</label>
                                    <input type="file" class="form-control" name="WhyChooseUsimage" id="whyChooseUsImageInput">
                                    @php($WhyChooseUsimage = \App\Models\Settings::get('WhyChooseUsimage'))
                                    @if($WhyChooseUsimage)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/'.$WhyChooseUsimage) }}"
                                                 alt="Why Choose Us" class="img-thumbnail" width="150">
                                        </div>
                                    @endif
                                    <img id="whyChooseUsImagePreview" src="#" class="img-thumbnail mt-2 d-none" width="150">
                                </div>
                            </div>
                        </div>

                        <!-- 👁️ Our Vision -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-eye text-success me-2"></i>
                                <h6 class="mb-0">{{ __('settings.our_vision') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="ourvisionTitel_En" name="ourvisionTitel_En"
                                                value="{{ old('ourvisionTitel_En', \App\Models\Settings::get('ourvisionTitel_En')) }}">
                                            <label for="ourvisionTitel_En">{{ __('settings.title') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="ourvisionTitel_Ar" name="ourvisionTitel_Ar"
                                                value="{{ old('ourvisionTitel_Ar', \App\Models\Settings::get('ourvisionTitel_Ar')) }}" dir="rtl">
                                            <label for="ourvisionTitel_Ar">{{ __('settings.title') }} (AR)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('settings.image') }}</label>
                                    <input type="file" class="form-control" name="ourvisionimage" id="visionImageInput">
                                    @php($ourvisionimage = \App\Models\Settings::get('ourvisionimage'))
                                    @if($ourvisionimage)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/'.$ourvisionimage) }}"
                                                 alt="Vision" class="img-thumbnail" width="150">
                                        </div>
                                    @endif
                                    <img id="visionImagePreview" src="#" class="img-thumbnail mt-2 d-none" width="150">
                                </div>
                            </div>
                        </div>

                        <!-- 🎯 Our Mission -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-bullseye text-warning me-2"></i>
                                <h6 class="mb-0">{{ __('settings.our_mission') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="ourmissionTitel_En" name="ourmissionTitel_En"
                                                value="{{ old('ourmissionTitel_En', \App\Models\Settings::get('ourmissionTitel_En')) }}">
                                            <label for="ourmissionTitel_En">{{ __('settings.title') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="ourmissionTitel_Ar" name="ourmissionTitel_Ar"
                                                value="{{ old('ourmissionTitel_Ar', \App\Models\Settings::get('ourmissionTitel_Ar')) }}" dir="rtl">
                                            <label for="ourmissionTitel_Ar">{{ __('settings.title') }} (AR)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('settings.image') }}</label>
                                    <input type="file" class="form-control" name="ourmissionimage" id="missionImageInput">
                                    @php($ourmissionimage = \App\Models\Settings::get('ourmissionimage'))
                                    @if($ourmissionimage)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/'.$ourmissionimage) }}"
                                                 alt="Mission" class="img-thumbnail" width="150">
                                        </div>
                                    @endif
                                    <img id="missionImagePreview" src="#" class="img-thumbnail mt-2 d-none" width="150">
                                </div>
                            </div>
                        </div>

                        <!-- ✍️ Blogs -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-blog text-danger me-2"></i>
                                <h6 class="mb-0">{{ __('settings.blogs') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="blogTitel_En" name="blogTitel_En"
                                                value="{{ old('blogTitel_En', \App\Models\Settings::get('blogTitel_En')) }}">
                                            <label for="blogTitel_En">{{ __('settings.title') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="blogTitel_Ar" name="blogTitel_Ar"
                                                value="{{ old('blogTitel_Ar', \App\Models\Settings::get('blogTitel_Ar')) }}" dir="rtl">
                                            <label for="blogTitel_Ar">{{ __('settings.title') }} (AR)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('settings.image') }}</label>
                                    <input type="file" class="form-control" name="blogimage" id="blogImageInput">
                                    @php($blogimage = \App\Models\Settings::get('blogimage'))
                                    @if($blogimage)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/'.$blogimage) }}"
                                                 alt="Blog" class="img-thumbnail" width="150">
                                        </div>
                                    @endif
                                    <img id="blogImagePreview" src="#" class="img-thumbnail mt-2 d-none" width="150">
                                </div>
                            </div>
                        </div>

                        <!-- 📞 Contact Us -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-headset text-primary me-2"></i>
                                <h6 class="mb-0">{{ __('settings.contact_us') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="ContactUsTitel_En" name="ContactUsTitel_En"
                                                value="{{ old('ContactUsTitel_En', \App\Models\Settings::get('ContactUsTitel_En')) }}">
                                            <label for="ContactUsTitel_En">{{ __('settings.title') }} (EN)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" id="ContactUsSubtitel_En" name="ContactUsSubtitel_En"
                                                style="height: 80px;">{{ old('ContactUsSubtitel_En', \App\Models\Settings::get('ContactUsSubtitel_En')) }}</textarea>
                                            <label for="ContactUsSubtitel_En">{{ __('settings.subtitle') }} (EN)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="ContactUsMainTitel_En" name="ContactUsMainTitel_En"
                                                value="{{ old('ContactUsMainTitel_En', \App\Models\Settings::get('ContactUsMainTitel_En')) }}">
                                            <label for="ContactUsMainTitel_En">{{ __('settings.main_title') }} (EN)</label>
                                        </div>
                                        <div class="form-floating">
                                            <textarea class="form-control" id="ContactUsMainSubtitel_En" name="ContactUsMainSubtitel_En"
                                                style="height: 80px;">{{ old('ContactUsMainSubtitel_En', \App\Models\Settings::get('ContactUsMainSubtitel_En')) }}</textarea>
                                            <label for="ContactUsMainSubtitel_En">{{ __('settings.main_subtitle') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="ContactUsTitel_Ar" name="ContactUsTitel_Ar"
                                                value="{{ old('ContactUsTitel_Ar', \App\Models\Settings::get('ContactUsTitel_Ar')) }}" dir="rtl">
                                            <label for="ContactUsTitel_Ar">{{ __('settings.title') }} (AR)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" id="ContactUsSubtitel_Ar" name="ContactUsSubtitel_Ar"
                                                style="height: 80px;" dir="rtl">{{ old('ContactUsSubtitel_Ar', \App\Models\Settings::get('ContactUsSubtitel_Ar')) }}</textarea>
                                            <label for="ContactUsSubtitel_Ar">{{ __('settings.subtitle') }} (AR)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="ContactUsMainTitel_Ar" name="ContactUsMainTitel_Ar"
                                                value="{{ old('ContactUsMainTitel_Ar', \App\Models\Settings::get('ContactUsMainTitel_Ar')) }}" dir="rtl">
                                            <label for="ContactUsMainTitel_Ar">{{ __('settings.main_title') }} (AR)</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" id="ContactUsMainSubtitel_Ar" name="ContactUsMainSubtitel_Ar"
                                                style="height: 80px;" dir="rtl">{{ old('ContactUsMainSubtitel_Ar', \App\Models\Settings::get('ContactUsMainSubtitel_Ar')) }}</textarea>
                                            <label for="ContactUsMainSubtitel_Ar">{{ __('settings.main_subtitle') }} (AR)</label>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">{{ __('settings.image') }}</label>
                                            <input type="file" class="form-control" name="ContactUsImage" id="contactUsImageInput">
                                            @php($ContactUsImage = \App\Models\Settings::get('ContactUsImage'))
                                            @if($ContactUsImage)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/'.$ContactUsImage) }}"
                                                         alt="Contact Us" class="img-thumbnail" width="150">
                                                </div>
                                            @endif
                                            <img id="contactUsImagePreview" src="#" class="img-thumbnail mt-2 d-none" width="150">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 📍 Contact Info -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-secondary me-2"></i>
                                <h6 class="mb-0">{{ __('settings.contact_information') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="phone1" name="phone1"
                                                value="{{ old('phone1', \App\Models\Settings::get('phone1')) }}">
                                            <label for="phone1">{{ __('settings.phone1') }}</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="phone2" name="phone2"
                                                value="{{ old('phone2', \App\Models\Settings::get('phone2')) }}">
                                            <label for="phone2">{{ __('settings.phone2') }}</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control" id="EmailAddress" name="EmailAddress"
                                                value="{{ old('EmailAddress', \App\Models\Settings::get('EmailAddress')) }}">
                                            <label for="EmailAddress">{{ __('settings.email') }}</label>
                                        </div>
                                        <div class="form-floating">
                                            <textarea class="form-control" id="Location" name="Location"
                                                style="height: 80px;">{{ old('Location', \App\Models\Settings::get('Location')) }}</textarea>
                                            <label for="Location">{{ __('settings.location') }} (EN)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" id="LocationAr" name="LocationAr"
                                                style="height: 80px;" dir="rtl">{{ old('LocationAr', \App\Models\Settings::get('LocationAr')) }}</textarea>
                                            <label for="LocationAr">{{ __('settings.location_ar') }}</label>
                                        </div>
                                        <div class="form-floating">
                                            <textarea class="form-control" id="maplocation" name="maplocation"
                                                style="height: 80px;">{{ old('maplocation', \App\Models\Settings::get('maplocation')) }}</textarea>
                                            <label for="maplocation">{{ __('settings.map_location') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 📱 Social Media -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-share-alt text-info me-2"></i>
                                <h6 class="mb-0">{{ __('settings.social_media') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="url" class="form-control" id="Facebooklink" name="Facebooklink"
                                                value="{{ old('Facebooklink', \App\Models\Settings::get('Facebooklink')) }}">
                                            <label for="Facebooklink">{{ __('settings.facebook') }}</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="url" class="form-control" id="LinkedinLink" name="LinkedinLink"
                                                value="{{ old('LinkedinLink', \App\Models\Settings::get('LinkedinLink')) }}">
                                            <label for="LinkedinLink">{{ __('settings.linkedin') }}</label>
                                        </div>
                                        <div class="form-floating">
                                            <input type="url" class="form-control" id="WhatsApplink" name="WhatsApplink"
                                                value="{{ old('WhatsApplink', \App\Models\Settings::get('WhatsApplink')) }}">
                                            <label for="WhatsApplink">{{ __('settings.whatsapp') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="url" class="form-control" id="instegramApplink" name="instegramApplink"
                                                value="{{ old('instegramApplink', \App\Models\Settings::get('instegramApplink')) }}">
                                            <label for="instegramApplink">{{ __('settings.instagram') }}</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="url" class="form-control" id="Xlink" name="Xlink"
                                                value="{{ old('Xlink', \App\Models\Settings::get('Xlink')) }}">
                                            <label for="Xlink">{{ __('settings.twitter') }}</label>
                                        </div>
                                        <div class="form-floating">
                                            <input type="url" class="form-control" id="TiktokLink" name="TiktokLink"
                                                value="{{ old('TiktokLink', \App\Models\Settings::get('TiktokLink')) }}">
                                            <label for="TiktokLink">{{ __('settings.tiktok') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 🎯 زر الحفظ -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('company-info.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-save me-1"></i> {{ __('Admin.Update') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // دالة عامة لمعاينة الصور
    function setupImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (!input || !preview) return;

        input.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    preview.src = ev.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('d-none');
            }
        });
    }

    // تفعيل المعاينة لجميع حقول الصور
    setupImagePreview('webSiteLogoInput', 'webSiteLogoPreview');
    setupImagePreview('navLogoInput', 'navLogoPreview');
    setupImagePreview('whyChooseUsImageInput', 'whyChooseUsImagePreview');
    setupImagePreview('visionImageInput', 'visionImagePreview');
    setupImagePreview('missionImageInput', 'missionImagePreview');
    setupImagePreview('blogImageInput', 'blogImagePreview');
    setupImagePreview('contactUsImageInput', 'contactUsImagePreview');
});
</script>
@endpush
@endsection