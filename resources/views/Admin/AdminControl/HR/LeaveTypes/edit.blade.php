@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.leave-type.index', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.LeaveTypes') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.EditLeaveType') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-edit me-1"></i> {{ __('HR.EditLeaveType') }}
                    </h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('HR.manager.leave-type.update', ['leaveType' => $leaveType->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- الاسم باللغتين -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.NameEn') }} *</label>
                                <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
                                       value="{{ old('name_en', $leaveType->name_en) }}" required>
                                @error('name_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.NameAr') }} *</label>
                                <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                                       value="{{ old('name_ar', $leaveType->name_ar) }}" required dir="rtl">
                                @error('name_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الرمز (Code) -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.Code') }} *</label>
                                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                       value="{{ old('code', $leaveType->code) }}" placeholder="مثال: ANNUAL" required>
                                <small class="form-text text-muted">
                                    {{ __('HR.CodeHelp') }}
                                </small>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.DefaultDaysPerYear') }}</label>
                                <input type="number" name="default_days_per_year" class="form-control @error('default_days_per_year') is-invalid @enderror"
                                       value="{{ old('default_days_per_year', $leaveType->default_days_per_year) }}" min="0" step="1">
                                @error('default_days_per_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الخيارات -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_paid" id="is_paid" value="1" {{ old('is_paid', $leaveType->is_paid) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_paid">
                                        {{ __('HR.IsPaid') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">{{ __('HR.IsPaidHelp') }}</small>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="can_accrue" id="can_accrue" value="1" {{ old('can_accrue', $leaveType->can_accrue) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="can_accrue">
                                        {{ __('HR.CanAccrue') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">{{ __('HR.CanAccrueHelp') }}</small>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="requires_attachment" id="requires_attachment" value="1" {{ old('requires_attachment', $leaveType->requires_attachment) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="requires_attachment">
                                        {{ __('HR.RequiresAttachment') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">{{ __('HR.RequiresAttachmentHelp') }}</small>
                            </div>
                        </div>

                        <!-- الإجراءات -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.leave-type.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> {{ __('HR.UpdateLeaveType') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection