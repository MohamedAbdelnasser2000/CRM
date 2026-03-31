
@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a></li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Notifications') }}</h3>
                </div>
                <div class="card-body p-0">
                    @forelse($notifications as $notification)
                        <div class="alert alert-{{ $notification->read_at ? 'secondary' : 'info' }} m-0 rounded-0">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <i class="bi bi-person-plus-fill fs-3 mt-1 {{ $notification->read_at ? 'text-muted' : 'text-success' }}"></i>
                                </div>
                                <div>
                                    <h5 class="mt-0 mb-1">
                                        {{ $notification->data['student_name'] ?? __('New Enrollment') }}
                                        @if(!$notification->read_at)
                                            <span class="badge bg-success">{{ __('New') }}</span>
                                        @endif
                                    </h5>
                                    <p class="mb-1">
                                        <strong>{{ __('Course') }}:</strong>
                                        @if(app()->getLocale() === 'ar')
                                            {{ $notification->data['course_title_ar'] ?? $notification->data['course_title_en'] }}
                                        @else
                                            {{ $notification->data['course_title_en'] ?? $notification->data['course_title_ar'] }}
                                        @endif
                                    </p>
                                    <p class="mb-1 text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $notification->created_at->format('Y-m-d H:i') }}
                                        &nbsp;•&nbsp;
                                        <a href="{{ $notification->data['url'] ?? '#' }}" class="text-decoration-underline">
                                            {{ __('View Details') }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash fs-1 text-muted"></i>
                            <p class="mt-3 text-muted">{{ __('No notifications found.') }}</p>
                        </div>
                    @endforelse
                </div>
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection