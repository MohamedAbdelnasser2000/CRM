@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('banners.index') }}">{{ __('Admin.Banners') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditBanner') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">{{ __('Admin.EditBanner') }}: {{ $banner->title_ar ?? $banner->title_en ?? '—' }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('banners.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('Admin.BackToList') }}
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data"
                              onsubmit="return confirm('{{ __('Admin.ConfirmUpdate') }}')">
                            @csrf
                            @method('PUT')

                            <!-- العناوين -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Title (EN)') }}</label>
                                        <input type="text" class="form-control @error('title_en') is-invalid @enderror"
                                               name="title_en" value="{{ old('title_en', $banner->title_en) }}" required>
                                        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Title (AR)') }}</label>
                                        <input type="text" class="form-control @error('title_ar') is-invalid @enderror"
                                               name="title_ar" value="{{ old('title_ar', $banner->title_ar) }}" dir="rtl" required>
                                        @error('title_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الوصف -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Description (EN)') }}</label>
                                        <textarea class="form-control @error('description_en') is-invalid @enderror"
                                                  name="description_en" rows="3">{{ old('description_en', $banner->description_en) }}</textarea>
                                        @error('description_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Description (AR)') }}</label>
                                        <textarea class="form-control @error('description_ar') is-invalid @enderror"
                                                  name="description_ar" rows="3" dir="rtl">{{ old('description_ar', $banner->description_ar) }}</textarea>
                                        @error('description_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- CTA: Button Text & Link -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Button Text (EN)') }}</label>
                                        <input type="text" class="form-control @error('button_title_en') is-invalid @enderror"
                                               name="button_title_en" value="{{ old('button_title_en', $banner->button_title_en) }}">
                                        @error('button_title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Button Text (AR)') }}</label>
                                        <input type="text" class="form-control @error('button_title_ar') is-invalid @enderror"
                                               name="button_title_ar" value="{{ old('button_title_ar', $banner->button_title_ar) }}" dir="rtl">
                                        @error('button_title_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Button Link') }}</label>
                                        <input type="url" class="form-control @error('button_link') is-invalid @enderror"
                                               name="button_link" value="{{ old('button_link', $banner->button_link) }}" placeholder="https://example.com">
                                        @error('button_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- إعدادات متقدمة -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Order') }}</label>
                                        <input type="number" class="form-control @error('order') is-invalid @enderror"
                                               name="order" value="{{ old('order', $banner->order ?? 0) }}" min="0">
                                        @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Status') }}</label>
                                        <select name="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                                            <option value="1" {{ old('is_active', $banner->is_active) == 1 ? 'selected' : '' }}>{{ __('Admin.Active') }}</option>
                                            <option value="0" {{ old('is_active', $banner->is_active) == 0 ? 'selected' : '' }}>{{ __('Admin.Inactive') }}</option>
                                        </select>
                                        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Start Date') }}</label>
                                        <input type="datetime-local" class="form-control @error('start_at') is-invalid @enderror"
                                               name="start_at" 
                                               value="{{ old('start_at', $banner->start_at ? $banner->start_at->format('Y-m-d\TH:i') : '') }}">
                                        @error('start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.End Date') }}</label>
                                        <input type="datetime-local" class="form-control @error('end_at') is-invalid @enderror"
                                               name="end_at" 
                                               value="{{ old('end_at', $banner->end_at ? $banner->end_at->format('Y-m-d\TH:i') : '') }}">
                                        @error('end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 🖼️ رفع صورة جديدة (اختياري) -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.Banner Image') }}
                                    @if($banner->image)
                                        <small class="text-muted">({{ __('Admin.Leave empty to keep current') }})</small>
                                    @endif
                                </label>
                                <input type="file" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       name="image" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                </small>

                                <!-- معاينة الصورة الحالية أو الجديدة -->
                                <div class="mt-2 d-flex flex-wrap gap-3 align-items-start">
                                    @if($banner->image)
                                        <div>
                                            <label class="form-label d-block">{{ __('Admin.Current Image') }}</label>
                                            <img src="{{ asset('storage/' . $banner->image) }}"
                                                 alt="{{ $banner->title_ar ?? $banner->title_en ?? 'Banner' }}"
                                                 class="img-thumbnail" 
                                                 style="max-height: 150px; max-width: 250px; object-fit: contain;">
                                        </div>
                                    @endif

                                    <div>
                                        <label class="form-label d-block">{{ __('Admin.New Preview') }}</label>
                                        <img id="imagePreview" src="#" alt="{{ __('Admin.New Image Preview') }}" 
                                             class="img-thumbnail d-none" 
                                             style="max-height: 150px; max-width: 250px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>

                            <!-- أزرار الحفظ والإلغاء -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('banners.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('Admin.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> {{ __('Admin.Save Changes') }}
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
    const imageInput = document.querySelector('input[name="image"]');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush