@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('OurServices.manage_services') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('OurServices.add_or_edit_services') }}</h3>
                    </div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('services.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf 

                            <div class="row g-4">
                                @for($i = 0; $i < 4; $i++)
                                    @php
                                        $service = $servicesArray[$i] ?? new App\Models\OurServices();
                                        $serviceNumber = $service->services_number ?? $i;
                                    @endphp

                                    <div class="col-12">
                                        <div class="card shadow-sm p-3 border">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="mb-0">{{ __('OurServices.service') }} #{{ $i + 1 }}</h5>
                                            </div>

                                            <input type="hidden" name="services[{{ $i }}][services_number]" value="{{ $serviceNumber }}">

                                            <div class="row g-3">
                                                {{-- Title AR --}}
                                                <div class="col-md-6">
                                                    <label for="titleAR_{{ $i }}" class="form-label">{{ __('OurServices.service_titleAR') }}</label>
                                                    <input type="text" 
                                                           id="titleAR_{{ $i }}" 
                                                           name="services[{{ $i }}][services_titleAR]" 
                                                           value="{{ old("services.$i.services_titleAR", $service->services_titleAR) }}"
                                                           class="form-control @error("services.$i.services_titleAR") is-invalid @enderror"
                                                           required minlength="3" maxlength="255" dir="rtl">
                                                    @error("services.$i.services_titleAR")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Title EN --}}
                                                <div class="col-md-6">
                                                    <label for="titleEN_{{ $i }}" class="form-label">{{ __('OurServices.service_titleEN') }}</label>
                                                    <input type="text" 
                                                           id="titleEN_{{ $i }}" 
                                                           name="services[{{ $i }}][services_titleEN]" 
                                                           value="{{ old("services.$i.services_titleEN", $service->services_titleEN) }}"
                                                           class="form-control @error("services.$i.services_titleEN") is-invalid @enderror"
                                                           required minlength="3" maxlength="255">
                                                    @error("services.$i.services_titleEN")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Description AR --}}
                                                <div class="col-md-6">
                                                    <label for="descriptionAR_{{ $i }}" class="form-label">{{ __('OurServices.service_descriptionAR') }}</label>
                                                    <textarea id="descriptionAR_{{ $i }}" 
                                                              name="services[{{ $i }}][services_descriptionAR]"
                                                              class="form-control @error("services.$i.services_descriptionAR") is-invalid @enderror"
                                                              rows="3" required minlength="10" maxlength="1000" dir="rtl">{{ old("services.$i.services_descriptionAR", $service->services_descriptionAR) }}</textarea>
                                                    @error("services.$i.services_descriptionAR")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Description EN --}}
                                                <div class="col-md-6">
                                                    <label for="descriptionEN_{{ $i }}" class="form-label">{{ __('OurServices.service_descriptionEN') }}</label>
                                                    <textarea id="descriptionEN_{{ $i }}" 
                                                              name="services[{{ $i }}][services_descriptionEN]"
                                                              class="form-control @error("services.$i.services_descriptionEN") is-invalid @enderror"
                                                              rows="3" required minlength="10" maxlength="1000">{{ old("services.$i.services_descriptionEN", $service->services_descriptionEN) }}</textarea>
                                                    @error("services.$i.services_descriptionEN")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                {{-- Icon --}}
                                                <div class="col-md-6">
                                                    <label for="icon_{{ $i }}" class="form-label">{{ __('OurServices.service_icon') }}</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i id="iconPreview_{{ $i }}" class="{{ old("services.$i.icon", $service->icon) ?? 'fas fa-cog' }}"></i>
                                                        </span>
                                                        <input type="text" 
                                                               id="icon_{{ $i }}" 
                                                               name="services[{{ $i }}][icon]" 
                                                               value="{{ old("services.$i.icon", $service->icon) }}"
                                                               class="form-control @error("services.$i.icon") is-invalid @enderror"
                                                               placeholder="fas fa-icon-name"
                                                               required>
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{{ __('OurServices.icon_hint') }}">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                    </div>
                                                    @error("services.$i.icon")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">
                                                        {{ __('OurServices.icon_hint') }} <a href="https://fontawesome.com/icons" target="_blank" rel="noopener">{{ __('OurServices.browse_icons') }}</a>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <div class="card-footer bg-transparent border-top mt-4 pt-3 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> {{ __('OurServices.save_services') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // تحديث معاينة الأيقونة فور الكتابة
        document.querySelectorAll('input[id^="icon_"]').forEach(input => {
            input.addEventListener('input', function () {
                const index = this.id.split('_')[1];
                const iconPreview = document.getElementById(`iconPreview_${index}`);
                const value = this.value.trim();
                if (value && /^(?:fas|far|fal|fab|fad)\sfa-/.test(value)) {
                    iconPreview.className = value;
                } else {
                    iconPreview.className = 'fas fa-ban text-danger';
                }
            });
        });

        // تفعيل التحقق من صحة النموذج يدويًا
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });

        // تفعيل التلميحات
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush