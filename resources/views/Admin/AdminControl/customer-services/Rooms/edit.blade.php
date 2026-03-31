@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('Rooms.index') }}">{{ __('Admin.RoomsManagement') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditRoom') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-door-open me-2"></i>
                        {{ __('Admin.EditRoom') }}
                    </h5>
                    <a href="{{ route('Rooms.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('Rooms.update', $room->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- 🔤 الاسم والكود -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $room->name) }}"
                                        placeholder=" " required>
                                    <label for="name">{{ __('Admin.RoomName') }} <span class="text-danger">*</span></label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('code') is-invalid @enderror"
                                        id="code"
                                        name="code"
                                        value="{{ old('code', $room->code) }}"
                                        placeholder=" " required>
                                    <label for="code">{{ __('Admin.RoomCode') }} <span class="text-danger">*</span></label>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ⚙️ السعة والحالة -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number"
                                        class="form-control @error('capacity') is-invalid @enderror"
                                        id="capacity"
                                        name="capacity"
                                        value="{{ old('capacity', $room->capacity) }}"
                                        min="1"
                                        placeholder=" ">
                                    <label for="capacity">{{ __('Admin.Capacity') }} <span class="text-danger">*</span></label>
                                    @error('capacity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('is_active') is-invalid @enderror"
                                        id="is_active"
                                        name="is_active" required>
                                        <option value="1" {{ (old('is_active', $room->is_active) == 1) ? 'selected' : '' }}>
                                            {{ __('Admin.Active') }}
                                        </option>
                                        <option value="0" {{ (old('is_active', $room->is_active) == 0) ? 'selected' : '' }}>
                                            {{ __('Admin.Inactive') }}
                                        </option>
                                    </select>
                                    <label for="is_active">{{ __('Admin.Status') }} <span class="text-danger">*</span></label>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 📝 الوصف -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <textarea
                                    class="form-control @error('description') is-invalid @enderror"
                                    id="description"
                                    name="description"
                                    placeholder=" "
                                    style="height: 120px;">{{ old('description', $room->description) }}</textarea>
                                <label for="description">{{ __('Admin.Description') }}</label>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🎯 زر التحديث -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('Rooms.index') }}" class="btn btn-outline-secondary px-4">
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