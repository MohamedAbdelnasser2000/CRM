@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('ourmission.index') }}">{{ __('Admin.missionsManagement') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.why_choose_us') }} - {{ __('Admin.add_info') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        {{ __('Admin.why_choose_us') }} - {{ __('Admin.add_info') }}
                    </h5>
                    <a href="{{ route('ourmission.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('ourmission.store') }}" method="POST" onsubmit="return confirm('{{ __('Admin.confirm_add') }}')">
                        @csrf

                        <!-- 🔤 العنوان (إنجليزي) -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder=" " required>
                                <label for="title">{{ __('Admin.title_en') }} <span class="text-danger">*</span></label>
                                @error('title')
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
                                    value="{{ old('title_ar') }}"
                                    placeholder=" " dir="rtl" required>
                                <label for="title_ar">{{ __('Admin.title_ar') }} <span class="text-danger">*</span></label>
                                @error('title_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🎨 الأيقونة -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control @error('icon') is-invalid @enderror"
                                    id="icon"
                                    name="icon"
                                    value="{{ old('icon') }}"
                                    placeholder=" ">
                                <label for="icon">{{ __('Admin.icon') }} <small class="text-muted">(مثل: fas fa-graduation-cap)</small></label>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🔢 الترتيب -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="number"
                                    class="form-control @error('order') is-invalid @enderror"
                                    id="order"
                                    name="order"
                                    value="{{ old('order') ?? 1 }}"
                                    min="1"
                                    placeholder=" " required>
                                <label for="order">{{ __('Admin.order') }} <span class="text-danger">*</span></label>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- ✅ أزرار الإجراءات -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('ourmission.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-plus-circle me-1"></i> {{ __('Admin.add') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection