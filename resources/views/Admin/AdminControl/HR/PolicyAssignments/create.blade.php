@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.policy-assignments.index', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.ManageAttendancePolicies') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AssignNewPolicy') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-1"></i> {{ __('HR.AssignNewPolicy') }}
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

                    <form action="{{ route('HR.manager.policy-assignments.store') }}" method="POST">
                        @csrf

                        <!-- اختيار نوع الكيان -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.AssignTo') }} *</label>
                                <select name="assignable_type" class="form-select @error('assignable_type') is-invalid @enderror" id="assignableType" required>
                                    <option value="">{{ __('HR.SelectType') }}</option>
                                    <option value="staff" {{ old('assignable_type', $type) == 'staff' ? 'selected' : '' }}>
                                        {{ __('HR.Staff') }}
                                    </option>
                                    <option value="department" {{ old('assignable_type', $type) == 'department' ? 'selected' : '' }}>
                                        {{ __('HR.Department') }}
                                    </option>
                                </select>
                                @error('assignable_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- اختيار الكيان -->
                            <div class="col-md-6">
                                <label class="form-label" id="entityLabel">
                                    {{ $type === 'staff' ? __('HR.SelectStaff') : __('HR.SelectDepartment') }} *
                                </label>
                                <select name="assignable_id" class="form-select @error('assignable_id') is-invalid @enderror" required>
                                    <option value="">{{ __('HR.SelectEntity') }}</option>
                                    @foreach($entities as $entity)
                                        @if($type === 'staff')
                                            <option value="{{ $entity->id }}" {{ old('assignable_id') == $entity->id ? 'selected' : '' }}>
                                                {{ $entity->first_name . ' ' . $entity->last_name }}
                                            </option>
                                        @else
                                            <option value="{{ $entity->id }}" {{ old('assignable_id') == $entity->id ? 'selected' : '' }}>
                                                {{ $entity->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('assignable_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- اختيار السياسة -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('HR.AttendancePolicy') }} *</label>
                                <select name="policy_id" class="form-select @error('policy_id') is-invalid @enderror" required>
                                    <option value="">{{ __('HR.SelectPolicy') }}</option>
                                    @foreach($policies as $policy)
                                        <option value="{{ $policy->id }}" {{ old('policy_id') == $policy->id ? 'selected' : '' }}>
                                            {{ $policy->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('policy_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الإجراءات -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.policy-assignments.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> {{ __('HR.AssignPolicy') }}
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
    const assignableType = document.getElementById('assignableType');

    // عند تغيير النوع، أعد تحميل الصفحة مع المعلمة الجديدة
    if (assignableType) {
        assignableType.addEventListener('change', function () {
            const type = this.value;
            if (type) {
                // حفظ قيمة البحث إن وجدت
                const url = new URL(window.location);
                url.searchParams.set('type', type);
                window.location.href = url.toString();
            }
        });
    }
});
</script>
@endpush

@endsection