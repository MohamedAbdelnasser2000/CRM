@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('blogs.edit') }}">{{ __('Admin.Blogs') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditBlog') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-edit me-2"></i>{{ __('Admin.EditBlog') }}: {{ $blog->titleAr ?? $blog->title ?? '—' }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('blogs.edit') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data"
                              onsubmit="return confirm('{{ __('Admin.ConfirmUpdateBlog') }}')">
                            @csrf
                            @method('PUT')

                            <!-- العناوين -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Title (EN)') }}</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                               name="title" value="{{ old('title', $blog->title) }}" required>
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Title (AR)') }}</label>
                                        <input type="text" class="form-control @error('titleAr') is-invalid @enderror"
                                               name="titleAr" value="{{ old('titleAr', $blog->titleAr) }}" dir="rtl" required>
                                        @error('titleAr')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- المحتوى -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Content (EN)') }}</label>
                                        <textarea class="form-control @error('content') is-invalid @enderror"
                                                  name="content" rows="6" required>{{ old('content', $blog->content) }}</textarea>
                                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Content (AR)') }}</label>
                                        <textarea class="form-control @error('contentAr') is-invalid @enderror"
                                                  name="contentAr" rows="6" dir="rtl" required>{{ old('contentAr', $blog->contentAr) }}</textarea>
                                        @error('contentAr')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الوسائط: صورة أو فيديو -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-images me-2"></i>{{ __('Admin.Media') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <!-- الصورة -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('Admin.Image') }}
                                                    @if($blog->image)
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
                                                <div class="mt-2 d-flex flex-wrap gap-3">
                                                    @if($blog->image)
                                                        <div>
                                                            <label class="form-label d-block">{{ __('Admin.Current Image') }}</label>
                                                            <img src="{{ asset('storage/blogs/' . $blog->image) }}"
                                                                 alt="{{ $blog->titleAr ?? $blog->title }}"
                                                                 class="img-thumbnail"
                                                                 style="max-height: 120px; max-width: 100%; object-fit: cover;">
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <label class="form-label d-block">{{ __('Admin.New Preview') }}</label>
                                                        <img id="imagePreview" src="#" alt="{{ __('Admin.New Image Preview') }}"
                                                             class="img-thumbnail d-none"
                                                             style="max-height: 120px; max-width: 100%; object-fit: cover;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- الفيديو -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('Admin.Video') }}
                                                    @if($blog->video)
                                                        <small class="text-muted">({{ __('Admin.Leave empty to keep current') }})</small>
                                                    @endif
                                                </label>
                                                <input type="file" 
                                                       class="form-control @error('video') is-invalid @enderror"
                                                       name="video" 
                                                       accept="video/mp4,video/webm,video/ogg"
                                                       id="videoInput">
                                                @error('video')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <small class="form-text text-muted">
                                                    {{ __('Admin.Allowed: mp4, webm, ogg. Max size: 10MB') }}
                                                </small>

                                                <!-- معاينة الفيديو الحالي أو الجديد -->
                                                <div class="mt-2 d-flex flex-wrap gap-3">
                                                    @if($blog->video)
                                                        <div>
                                                            <label class="form-label d-block">{{ __('Admin.Current Video') }}</label>
                                                            <video controls class="w-100"
                                                                   style="max-height: 120px; background: #000; border-radius: 4px;">
                                                                <source src="{{ asset('storage/blogs/' . $blog->video) }}" type="video/mp4">
                                                                {{ __('Admin.Your browser does not support the video tag.') }}
                                                            </video>
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <label class="form-label d-block">{{ __('Admin.New Preview') }}</label>
                                                        <video id="videoPreview" controls class="w-100 d-none"
                                                               style="max-height: 120px; background: #000; border-radius: 4px;">
                                                            <source src="#" type="video/mp4">
                                                        </video>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- خيارات النشر -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1"
                                       {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_published">
                                    {{ __('Admin.PublishImmediately') }}
                                </label>
                                <small class="form-text text-muted">
                                    {{ __('Admin.If unchecked, the blog will be saved as a draft.') }}
                                </small>
                            </div>

                            <!-- أزرار الحفظ والإلغاء -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('blogs.edit') }}" class="btn btn-secondary">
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
    // معاينة الصورة الجديدة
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

    // معاينة الفيديو الجديد
    const videoInput = document.getElementById('videoInput');
    const videoPreview = document.getElementById('videoPreview');
    
    if (videoInput && videoPreview) {
        videoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('video/')) {
                const url = URL.createObjectURL(file);
                const source = videoPreview.querySelector('source');
                source.src = url;
                videoPreview.load();
                videoPreview.classList.remove('d-none');
            } else {
                videoPreview.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush