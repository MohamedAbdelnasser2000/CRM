
@extends('layouts.Dashboard')

@section('title', __('HR.EditBonus'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('HR.EditBonus') }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{-- عرض رسائل النجاح --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- عرض رسائل الخطأ العامة --}}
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

                    <form action="{{ route('HR.manager.payroll.bonuses.update', $bonus->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- معلومات الموظف (للعرض فقط حسب الـ Controller لا يمكن تعديله) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('HR.Staff') }}</label>
                                <input type="text" class="form-control" value="{{ $bonus->staff->full_name ?? $bonus->staff->first_name }}" disabled readonly>
                                <input type="hidden" name="staff_id" value="{{ $bonus->staff_id }}">
                            </div>

                            {{-- حالة المكافأة --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('HR.Status') }}</label>
                                <input type="text" class="form-control" value="{{ __($bonus->status) }}" disabled readonly>
                            </div>
                        </div>

                        <div class="row">
                            {{-- العنوان --}}
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">{{ __('HR.Title') }} <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $bonus->title) }}" 
                                       required 
                                       maxlength="255">
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            {{-- النوع --}}
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">{{ __('HR.Type') }} <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">{{ __('HR.SelectType') }}</option>
                                    <option value="performance" {{ old('type', $bonus->type) == 'performance' ? 'selected' : '' }}>{{ __('HR.Performance') }}</option>
                                    <option value="holiday" {{ old('type', $bonus->type) == 'holiday' ? 'selected' : '' }}>{{ __('HR.Holiday') }}</option>
                                    <option value="achievement" {{ old('type', $bonus->type) == 'achievement' ? 'selected' : '' }}>{{ __('HR.Achievement') }}</option>
                                    <option value="commission" {{ old('type', $bonus->type) == 'commission' ? 'selected' : '' }}>{{ __('HR.Commission') }}</option>
                                    <option value="other" {{ old('type', $bonus->type) == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                </select>
                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- المبلغ --}}
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">{{ __('HR.Amount') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ __('HR.Currency') }}</span>
                                    <input type="number" 
                                           name="amount" 
                                           id="amount" 
                                           class="form-control @error('amount') is-invalid @enderror" 
                                           value="{{ old('amount', $bonus->amount) }}" 
                                           step="0.01" 
                                           min="0.01" 
                                           max="999999999.99" 
                                           required>
                                </div>
                                @error('amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            {{-- التاريخ --}}
                            <div class="col-md-6 mb-3">
                                <label for="bonus_date" class="form-label">{{ __('HR.BonusDate') }} <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="bonus_date" 
                                       id="bonus_date" 
                                       class="form-control @error('bonus_date') is-invalid @enderror" 
                                       value="{{ old('bonus_date', is_object($bonus->bonus_date) ? $bonus->bonus_date->format('Y-m-d') : date('Y-m-d', strtotime($bonus->bonus_date))) }}" 
                                       max="{{ date('Y-m-d') }}" 
                                       required>
                                @error('bonus_date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- خاضع للضريبة --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="is_taxable" 
                                           id="is_taxable" 
                                           value="1" 
                                           {{ old('is_taxable', $bonus->is_taxable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_taxable">{{ __('HR.IsTaxable') }}</label>
                                </div>
                            </div>
                        </div>

                        {{-- الوصف --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">{{ __('HR.Description') }}</label>
                            <textarea name="description" 
                                      id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" 
                                      maxlength="1000">{{ old('description', $bonus->description) }}</textarea>
                            <div class="form-text">{{ __('HR.MaxCharacters') }}: 1000</div>
                            @error('description')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-default">{{ __('HR.Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> {{ __('HR.Update') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* تنسيقات إضافية إذا لزم الأمر */
    .form-label {
        font-weight: 500;
    }
    .text-danger {
        color: #dc3545 !important;
    }
</style>
@endsection