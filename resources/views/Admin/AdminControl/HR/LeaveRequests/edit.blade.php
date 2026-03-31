@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.leave-request.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.LeaveRequests') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.EditRequest') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-edit me-1"></i> {{ __('hr.EditRequest') }}
                    </h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ __($error) }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- ✅ تم التصحيح: 'leaveRequest' بدلاً من 'leave_request' --}}
                    <form action="{{ route('HR.manager.leave-request.update', [
                            'leaveRequest' => $leaveRequest->id,
                            'locale' => app()->getLocale()
                        ]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.Staff') }} *</label>
                                <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
                                    <option value="">{{ __('hr.SelectStaff') }}</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" {{ old('staff_id', $leaveRequest->staff_id) == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name . ' ' . $staff->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('staff_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.LeaveType') }} *</label>
                                <select name="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required>
                                    <option value="">{{ __('hr.SelectLeaveType') }}</option>
                                    @foreach($leaveTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('leave_type_id', $leaveRequest->leave_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('leave_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.StartDate') }} *</label>
                                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date', $leaveRequest->start_date) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.EndDate') }} *</label>
                                <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                       value="{{ old('end_date', $leaveRequest->end_date) }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.Status') }} *</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status', $leaveRequest->status) == 'pending' ? 'selected' : '' }}>{{ __('hr.Pending') }}</option>
                                    <option value="approved" {{ old('status', $leaveRequest->status) == 'approved' ? 'selected' : '' }}>{{ __('hr.Approved') }}</option>
                                    <option value="rejected" {{ old('status', $leaveRequest->status) == 'rejected' ? 'selected' : '' }}>{{ __('hr.Rejected') }}</option>
                                    <option value="cancelled" {{ old('status', $leaveRequest->status) == 'cancelled' ? 'selected' : '' }}>{{ __('hr.Cancelled') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('hr.Reason') }}</label>
                                <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" 
                                          rows="3" placeholder="{{ __('hr.OptionalReason') }}">{{ old('reason', $leaveRequest->reason) }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.leave-request.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> {{ __('hr.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> {{ __('hr.UpdateRequest') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection