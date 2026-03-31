@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('ourmissionTitel.index') }}">{{ __('Admin.OurMissionManagement') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditAboutTitle') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        {{ __('Admin.EditAboutTitle') }}
                    </h5>
                    <a href="{{ route('ourmissionTitel.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('ourmissionTitel.update', $ourmissionTitel) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- 🔤 العنوان (إنجليزي) -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control @error('title_en') is-invalid @enderror"
                                    id="title_en"
                                    name="title_en"
                                    value="{{ old('title_en', $ourmissionTitel->title_en) }}"
                                    placeholder=" " required>
                                <label for="title_en">{{ __('Admin.TitleEn') }} <span class="text-danger">*</span></label>
                                @error('title_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🔤 العنوان (عربي) -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control @error('title_ar') is-invalid @enderror"
                                    id="title_ar"
                                    name="title_ar"
                                    value="{{ old('title_ar', $ourmissionTitel->title_ar) }}"
                                    placeholder=" " dir="rtl" required>
                                <label for="title_ar">{{ __('Admin.TitleAr') }} <span class="text-danger">*</span></label>
                                @error('title_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- ✅ زر التحديث -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('ourmissionTitel.index') }}" class="btn btn-outline-secondary px-4">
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
@endsection