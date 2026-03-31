@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('team.edit') }}">{{ __('Admin.Team') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditTeamMember') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-edit me-2"></i>{{ __('Admin.EditTeamMember') }}: {{ $member->name_ar ?? $member->name_en ?? '—' }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('team.edit') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('team.update', $member->id) }}" method="POST" enctype="multipart/form-data"
                              onsubmit="return confirm('{{ __('Admin.ConfirmUpdateTeamMember') }}')">
                            @csrf
                            @method('PUT')

                            <!-- الاسم -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Name (EN)') }}</label>
                                        <input type="text" class="form-control @error('name_en') is-invalid @enderror"
                                               name="name_en" value="{{ old('name_en', $member->name_en) }}" required>
                                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Name (AR)') }}</label>
                                        <input type="text" class="form-control @error('name_ar') is-invalid @enderror"
                                               name="name_ar" value="{{ old('name_ar', $member->name_ar) }}" dir="rtl" required>
                                        @error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الوظيفة -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Position (EN)') }}</label>
                                        <input type="text" class="form-control @error('position_en') is-invalid @enderror"
                                               name="position_en" value="{{ old('position_en', $member->position_en) }}" required>
                                        @error('position_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Position (AR)') }}</label>
                                        <input type="text" class="form-control @error('position_ar') is-invalid @enderror"
                                               name="position_ar" value="{{ old('position_ar', $member->position_ar) }}" dir="rtl" required>
                                        @error('position_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الوصف -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Bio (EN)') }}</label>
                                        <textarea class="form-control @error('bio_en') is-invalid @enderror"
                                                  name="bio_en" rows="4">{{ old('bio_en', $member->bio_en) }}</textarea>
                                        @error('bio_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Bio (AR)') }}</label>
                                        <textarea class="form-control @error('bio_ar') is-invalid @enderror"
                                                  name="bio_ar" rows="4" dir="rtl">{{ old('bio_ar', $member->bio_ar) }}</textarea>
                                        @error('bio_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الصورة -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.Image') }}
                                    @if($member->image)
                                        <small class="text-muted">({{ __('Admin.Leave empty to keep current') }})</small>
                                    @endif
                                </label>
                                <input type="file" 
                                       class="form-control @error('image') is-invalid @enderror"
                                       name="image" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       id="imageInput">
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="form-text text-muted">
                                    {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                </small>

                                <!-- معاينة الصورة الحالية أو الجديدة -->
                                <div class="mt-2 d-flex flex-wrap gap-3 align-items-start">
                                    @if($member->image)
                                        <div>
                                            <label class="form-label d-block">{{ __('Admin.Current Image') }}</label>
                                            <img src="{{ asset('storage/team/' . $member->image) }}"
                                                 alt="{{ $member->name_ar ?? $member->name_en }}"
                                                 class="img-thumbnail rounded-circle"
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    @endif

                                    <div>
                                        <label class="form-label d-block">{{ __('Admin.New Preview') }}</label>
                                        <img id="imagePreview" src="#" alt="{{ __('Admin.New Image Preview') }}"
                                             class="img-thumbnail rounded-circle d-none"
                                             style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                </div>
                            </div>

                            <!-- روابط التواصل الاجتماعي -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-share-alt me-2"></i>{{ __('Admin.SocialLinks') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><i class="fab fa-facebook-f text-primary me-2"></i>{{ __('Admin.Facebook') }}</label>
                                                <input type="url" class="form-control @error('facebook') is-invalid @enderror"
                                                       name="facebook" value="{{ old('facebook', $member->facebook) }}"
                                                       placeholder="https://facebook.com/...">
                                                @error('facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><i class="fab fa-twitter text-info me-2"></i>{{ __('Admin.Twitter') }}</label>
                                                <input type="url" class="form-control @error('twitter') is-invalid @enderror"
                                                       name="twitter" value="{{ old('twitter', $member->twitter) }}"
                                                       placeholder="https://twitter.com/...">
                                                @error('twitter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><i class="fab fa-linkedin-in text-primary me-2"></i>{{ __('Admin.Linkedin') }}</label>
                                                <input type="url" class="form-control @error('linkedin') is-invalid @enderror"
                                                       name="linkedin" value="{{ old('linkedin', $member->linkedin) }}"
                                                       placeholder="https://linkedin.com/in/...">
                                                @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><i class="fab fa-instagram text-danger me-2"></i>{{ __('Admin.Instagram') }}</label>
                                                <input type="url" class="form-control @error('instagram') is-invalid @enderror"
                                                       name="instagram" value="{{ old('instagram', $member->instagram) }}"
                                                       placeholder="https://instagram.com/...">
                                                @error('instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الترتيب والحالة -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.DisplayOrder') }}</label>
                                        <input type="number" class="form-control @error('order') is-invalid @enderror"
                                               name="order" value="{{ old('order', $member->order) }}" min="0">
                                        @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <small class="form-text text-muted">
                                            {{ __('Admin.Lower numbers appear first.') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-check" style="margin-top: 32px;">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                                               {{ old('is_active', $member->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('Admin.Active') }}
                                        </label>
                                        <br>
                                        <small class="form-text text-muted">
                                            {{ __('Admin.If unchecked, this member will not appear on the website.') }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- أزرار الحفظ والإلغاء -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('team.edit') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i> {{ __('Admin.SaveChanges') }}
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
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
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