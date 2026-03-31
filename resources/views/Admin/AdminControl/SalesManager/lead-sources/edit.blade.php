@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.lead-sources.index') }}">{{ __('SalesManager.LeadSources') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('SalesManager.EditLeadSource') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('SalesManager.EditLeadSource') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('sales.manager.lead-sources.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('SalesManager.BackToList') }}
                            </a>
                        </div>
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

                        <form action="{{ route('sales.manager.lead-sources.update', $leadSource) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- الاسم ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.NameEN') }} *</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
                                           value="{{ old('name_en', $leadSource->name_en) }}" required>
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.NameAR') }} *</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                                           value="{{ old('name_ar', $leadSource->name_ar) }}" required>
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الوصف ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.DescriptionEN') }}</label>
                                    <textarea name="description_en" class="form-control" rows="2">{{ old('description_en', $leadSource->description_en) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.DescriptionAR') }}</label>
                                    <textarea name="description_ar" class="form-control" rows="2">{{ old('description_ar', $leadSource->description_ar) }}</textarea>
                                </div>
                            </div>

                            <!-- التصنيف والتكلفة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.Category') }}</label>
                                    <input type="text" name="category" class="form-control"
                                           value="{{ old('category', $leadSource->category) }}"
                                           placeholder="{{ __('SalesManager.ExDigitalSocial') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.TotalCost') }} ({{ __('EGP') }}) *</label>
                                    <input type="number" step="0.01" name="total_cost"
                                           class="form-control @error('total_cost') is-invalid @enderror"
                                           value="{{ old('total_cost', $leadSource->total_cost ?? 0) }}" min="0" required>
                                    @error('total_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الإيرادات (اختياري) -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('SalesManager.TotalRevenue') }} ({{ __('EGP') }})</label>
                                    <input type="number" step="0.01" name="total_revenue"
                                           class="form-control @error('total_revenue') is-invalid @enderror"
                                           value="{{ old('total_revenue', $leadSource->total_revenue ?? '') }}" min="0">
                                    @error('total_revenue')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('SalesManager.OptionalForROI') }}
                                    </small>
                                </div>
                            </div>

                            <!-- الإعدادات -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h5>{{ __('SalesManager.Settings') }}</h5>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                               {{ (old('is_active', $leadSource->is_active)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('SalesManager.Active') }}
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="is_trackable" id="is_trackable" value="1"
                                               {{ (old('is_trackable', $leadSource->is_trackable)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_trackable">
                                            {{ __('SalesManager.Trackable') }}
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="is_manual_entry_allowed" id="is_manual_entry_allowed" value="1"
                                               {{ (old('is_manual_entry_allowed', $leadSource->is_manual_entry_allowed)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_manual_entry_allowed">
                                            {{ __('SalesManager.ManualEntryAllowed') }}
                                        </label>
                                    </div>
                                    <div class="form-text">
                                        {{ __('SalesManager.TrackableHelp') }}
                                    </div>
                                </div>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('sales.manager.lead-sources.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('SalesManager.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> {{ __('SalesManager.UpdateLeadSource') }}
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