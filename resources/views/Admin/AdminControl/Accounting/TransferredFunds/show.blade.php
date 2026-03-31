@extends('layouts.Dashboard')

@section('title', __('Transfer Details') . ' #' . $transfer->id)

@push('styles')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    body { background-color: #f8f9fc; }
    
    .card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 2rem 0 rgba(58, 59, 69, 0.15);
    }
    
    .card-header {
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border-bottom: 1px solid rgba(0,0,0,0.05);
        border-radius: 1rem 1rem 0 0 !important;
        padding: 1.25rem 1.5rem;
    }
    
    .card-header.bg-gradient-primary {
        background: var(--primary-gradient);
        color: white;
        border: none;
    }
    
    .card-header.bg-gradient-success {
        background: var(--success-gradient);
        color: white;
        border: none;
    }
    
    .card-header.bg-gradient-warning {
        background: var(--warning-gradient);
        color: white;
        border: none;
    }
    
    .card-header.bg-gradient-info {
        background: var(--info-gradient);
        color: white;
        border: none;
    }
    
    .border-start-4 {
        border-left-width: 4px !important;
        border-left-style: solid;
    }
    
    .badge-pill {
        border-radius: 50rem;
        padding: 0.5em 1em;
        font-weight: 500;
    }
    
    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #858796;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #2e3440;
        font-weight: 600;
    }
    
    .info-value.large {
        font-size: 1.5rem;
        color: #4e73df;
    }
    
    .avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
        background: var(--primary-gradient);
    }
    
    .avatar-lg {
        width: 80px;
        height: 80px;
        font-size: 1.5rem;
    }
    
    .timeline {
        position: relative;
        padding-left: 1.5rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0.4rem;
        top: 0.5rem;
        bottom: 0.5rem;
        width: 2px;
        background: #e3e6f0;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 1.25rem;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.35rem;
        top: 0.25rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #4e73df;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #4e73df;
    }
    
    .timeline-item.completed::before {
        background: #1cc88a;
        box-shadow: 0 0 0 2px #1cc88a;
    }
    
    .receipt-image {
        max-height: 400px;
        object-fit: contain;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .receipt-image:hover {
        transform: scale(1.02);
    }
    
    .action-btn {
        transition: all 0.2s;
    }
    
    .action-btn:hover {
        transform: scale(1.05);
    }
    
    .wallet-card {
        position: relative;
        overflow: hidden;
    }
    
    .wallet-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.1);
    }
    
    .course-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
        .info-value.large { font-size: 1.25rem; }
        .avatar-lg { width: 60px; height: 60px; font-size: 1.2rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    
    {{-- 🔝 Header Section --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">
                    <i class="fas fa-exchange-alt me-2 text-primary"></i>
                    {{ __('Transfer Details') }}
                </h1>
                <span class="badge badge-pill 
                    @if($transfer->status === 'completed') bg-success
                    @elseif($transfer->status === 'pending') bg-warning text-dark
                    @elseif($transfer->status === 'cancelled') bg-danger
                    @elseif($transfer->status === 'refunded') bg-info
                    @else bg-secondary
                    @endif">
                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                    {{ __('status.' . $transfer->status) }}
                </span>
            </div>
            
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('accounting.dashboard') }}" class="text-decoration-none text-muted">
                            <i class="fas fa-home me-1"></i> {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('accounting.transferred-funds.index') }}" class="text-decoration-none text-muted">
                            {{ __('Transferred Funds') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-primary">{{ __('Details') }}</li>
                </ol>
            </nav>
        </div>
        
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('accounting.transferred-funds.index') }}" 
               class="btn btn-outline-secondary action-btn">
                <i class="fas fa-arrow-right me-1"></i> {{ __('Back') }}
            </a>
            
            @if($transfer->status === 'pending' && !$transfer->entered_treasury)
                @can('confirm_treasury_entry')
                <button type="button" 
                        class="btn btn-success action-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#confirmTreasuryModal">
                    <i class="fas fa-check-circle me-1"></i> {{ __('Confirm Treasury') }}
                </button>
                @endcan
            @endif
            
            @can('edit_transferred_funds')
            <a href="{{ route('accounting.transferred-funds.edit', $transfer->id) }}" 
               class="btn btn-primary action-btn">
                <i class="fas fa-edit me-1"></i> {{ __('Edit') }}
            </a>
            @endcan
        </div>
    </div>

    {{-- 🔔 Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-check-circle fa-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-exclamation-circle fa-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-exclamation-triangle fa-lg"></i>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        
        {{-- 📊 Main Content Column --}}
        <div class="col-lg-8">
            
            {{-- 💰 Transfer Summary Card --}}
            <div class="card mb-4">
                <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-receipt me-2"></i> {{ __('Transfer Summary') }}
                    </h6>
                    <span class="badge bg-white text-primary">
                        #{{ Str::limit($transfer->id, 8, '...') }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        {{-- Amount --}}
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <div class="info-label">{{ __('Amount') }}</div>
                                <div class="info-value large">
                                    {{ number_format($transfer->amount, 2) }} 
                                    <small class="text-muted fs-6">{{ $transfer->currency }}</small>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Payment Method --}}
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <div class="info-label">{{ __('Payment Method') }}</div>
                                <div class="info-value">
                                    <i class="fas 
                                        @if($transfer->payment_method == 'cash') fa-money-bill-wave text-success
                                        @elseif($transfer->payment_method == 'visa') fa-credit-card text-primary
                                        @elseif($transfer->payment_method == 'bank_transfer') fa-university text-info
                                        @else fa-wallet text-warning
                                        @endif me-2"></i>
                                    {{ __('payment_methods.' . $transfer->payment_method) ?? $transfer->payment_method }}
                                </div>
                            </div>
                        </div>
                        
                        {{-- Transaction Reference --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Transaction Reference') }}</div>
                            <div class="info-value text-break">
                                {{ $transfer->transaction_reference ?? '—' }}
                            </div>
                        </div>
                        
                        {{-- Transaction ID --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Transaction ID') }}</div>
                            <div class="info-value text-break small">
                                {{ $transfer->transaction_id ?? '—' }}
                            </div>
                        </div>
                        
                        {{-- Treasury Status --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Treasury Status') }}</div>
                            <div>
                                @if($transfer->entered_treasury)
                                    <span class="badge bg-success badge-pill">
                                        <i class="fas fa-check me-1"></i> {{ __('Entered') }}
                                    </span>
                                    <div class="small text-muted mt-1">
                                        {{ $transfer->treasury_confirmed_at?->format('Y-m-d H:i') }}
                                    </div>
                                @else
                                    <span class="badge bg-warning text-dark badge-pill">
                                        <i class="fas fa-clock me-1"></i> {{ __('Pending') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        {{-- Transfer Date --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Transfer Date') }}</div>
                            <div class="info-value">
                                {{ $transfer->transferred_at?->format('Y-m-d H:i') ?? '—' }}
                            </div>
                        </div>
                        
                        {{-- Notes --}}
                        @if($transfer->notes)
                        <div class="col-12">
                            <div class="info-label">{{ __('Notes') }}</div>
                            <div class="p-2 bg-light rounded border">
                                <p class="mb-0 small">{{ $transfer->notes }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 👥 Wallets Transfer Card --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-wallet me-2"></i> {{ __('Wallet Transfer') }}
                    </h6>
                    <i class="fas fa-exchange-alt text-muted"></i>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        {{-- From Wallet --}}
                        <div class="col-md-6">
                            <div class="card wallet-card border-danger border-start-4 h-100">
                                <div class="card-header bg-light">
                                    <h6 class="m-0 text-danger fw-bold">
                                        <i class="fas fa-arrow-up me-1"></i> {{ __('From') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($transfer->fromWallet)
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="avatar">
                                                {{ mb_substr($transfer->fromWallet->name_ar ?? $transfer->fromWallet->name_en ?? 'W', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">
                                                    {{ $transfer->fromWallet->name_ar ?? $transfer->fromWallet->name_en }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ __('type.' . $transfer->fromWallet->type) ?? $transfer->fromWallet->type }}
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-2 small">
                                            @if($transfer->fromWallet->account_number)
                                            <div class="col-12">
                                                <span class="text-muted">{{ __('Account') }}:</span>
                                                <span class="fw-bold">{{ $transfer->fromWallet->account_number }}</span>
                                            </div>
                                            @endif
                                            @if($transfer->fromWallet->iban)
                                            <div class="col-12">
                                                <span class="text-muted">{{ __('IBAN') }}:</span>
                                                <span class="fw-bold">{{ $transfer->fromWallet->iban }}</span>
                                            </div>
                                            @endif
                                            <div class="col-6">
                                                <span class="text-muted">{{ __('Currency') }}:</span>
                                                <span class="fw-bold">{{ $transfer->fromWallet->currency }}</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="text-muted">{{ __('Balance') }}:</span>
                                                <span class="fw-bold text-success">
                                                    {{ number_format($transfer->fromWallet->current_balance, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-4 text-muted">
                                            <i class="fas fa-wallet fa-2x mb-2"></i>
                                            <p class="mb-0">{{ __('No Source Wallet') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- To Wallet --}}
                        <div class="col-md-6">
                            <div class="card wallet-card border-success border-start-4 h-100">
                                <div class="card-header bg-light">
                                    <h6 class="m-0 text-success fw-bold">
                                        <i class="fas fa-arrow-down me-1"></i> {{ __('To') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($transfer->toWallet)
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="avatar" style="background: var(--success-gradient);">
                                                {{ mb_substr($transfer->toWallet->name_ar ?? $transfer->toWallet->name_en ?? 'W', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">
                                                    {{ $transfer->toWallet->name_ar ?? $transfer->toWallet->name_en }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ __('type.' . $transfer->toWallet->type) ?? $transfer->toWallet->type }}
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-2 small">
                                            @if($transfer->toWallet->account_number)
                                            <div class="col-12">
                                                <span class="text-muted">{{ __('Account') }}:</span>
                                                <span class="fw-bold">{{ $transfer->toWallet->account_number }}</span>
                                            </div>
                                            @endif
                                            @if($transfer->toWallet->iban)
                                            <div class="col-12">
                                                <span class="text-muted">{{ __('IBAN') }}:</span>
                                                <span class="fw-bold">{{ $transfer->toWallet->iban }}</span>
                                            </div>
                                            @endif
                                            <div class="col-6">
                                                <span class="text-muted">{{ __('Currency') }}:</span>
                                                <span class="fw-bold">{{ $transfer->toWallet->currency }}</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="text-muted">{{ __('Balance') }}:</span>
                                                <span class="fw-bold text-success">
                                                    {{ number_format($transfer->toWallet->current_balance, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-4 text-muted">
                                            <i class="fas fa-wallet fa-2x mb-2"></i>
                                            <p class="mb-0">{{ __('No Destination Wallet') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 🎓 Enrollment & Course Details Card --}}
            @if($transfer->enrollment)
            <div class="card mb-4">
                <div class="card-header bg-gradient-warning d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-graduation-cap me-2"></i> {{ __('Enrollment Details') }}
                    </h6>
                    <span class="badge bg-white text-warning">
                        {{ __('enrollment_status.' . $transfer->enrollment->status) ?? $transfer->enrollment->status }}
                    </span>
                </div>
                <div class="card-body">
                    {{-- Course Banner --}}
                    @if($transfer->enrollment->course)
                    <div class="course-banner mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1 fw-bold">
                                    {{ $transfer->enrollment->course->name_ar ?? $transfer->enrollment->course->name_en }}
                                </h5>
                                @if($transfer->enrollment->course->schedule)
                                    <p class="mb-0 small opacity-75">
                                        <i class="far fa-clock me-1"></i> {{ $transfer->enrollment->course->schedule }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-end">
                                <div class="h4 mb-0 fw-bold">
                                    {{ number_format($transfer->enrollment->course->price ?? 0, 2) }} EGP
                                </div>
                                <small class="opacity-75">{{ __('Course Price') }}</small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row g-4">
                        {{-- Student Info --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Student') }}</div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar bg-info">
                                    {{ mb_substr(($transfer->enrollment->student?->name ?? 'S'), 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold">
                                        {{ $transfer->enrollment->student?->name ?? '—' }}
                                    </div>
                                    @if($transfer->enrollment->student?->email)
                                        <small class="text-muted d-block">
                                            {{ $transfer->enrollment->student?->email }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Enrollment Date --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Enrollment Date') }}</div>
                            <div class="info-value">
                                {{ $transfer->enrollment->enrolled_at?->format('Y-m-d') ?? $transfer->enrollment->created_at?->format('Y-m-d') ?? '—' }}
                            </div>
                        </div>

                        {{-- Course Dates --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Course Period') }}</div>
                            <div class="small">
                                <i class="far fa-calendar-alt me-1 text-primary"></i>
                                {{ $transfer->enrollment->course?->start_date?->format('Y-m-d') ?? '—' }}
                                <span class="mx-1">→</span>
                                {{ $transfer->enrollment->course?->end_date?->format('Y-m-d') ?? '—' }}
                            </div>
                        </div>

                        {{-- Payment Status --}}
                        <div class="col-md-6">
                            <div class="info-label">{{ __('Payment Status') }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge bg-success">
                                    {{ __('Paid') }}: {{ number_format($transfer->enrollment->price_paid ?? 0, 2) }}
                                </span>
                                @if(($transfer->enrollment->price_remaining ?? 0) > 0)
                                <span class="badge bg-danger">
                                    {{ __('Remaining') }}: {{ number_format($transfer->enrollment->price_remaining ?? 0, 2) }}
                                </span>
                                @endif
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        @php
                            $totalPrice = $transfer->enrollment->course?->price ?? 0;
                            $paid = $transfer->enrollment->price_paid ?? 0;
                            $progress = $totalPrice > 0 ? min(100, ($paid / $totalPrice) * 100) : 0;
                        @endphp
                        <div class="col-12">
                            <div class="info-label">{{ __('Payment Progress') }}</div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ $progress }}%"
                                     aria-valuenow="{{ $progress }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                            <small class="text-muted">{{ number_format($progress, 0) }}% {{ __('completed') }}</small>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.enrollments.show', $transfer->enrollment->id) }}" 
                           target="_blank"
                           class="btn btn-outline-warning">
                            <i class="fas fa-external-link-alt me-1"></i> {{ __('View Full Enrollment') }}
                        </a>
                    </div>
                </div>
            </div>
            @endif

            {{-- 🧾 Receipt Image Card --}}
            @if($receiptUrl)
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-image me-2"></i> {{ __('Receipt Image') }}
                    </h6>
                    <a href="{{ $receiptUrl }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-expand me-1"></i> {{ __('Full Size') }}
                    </a>
                </div>
                <div class="card-body text-center">
                    <img src="{{ $receiptUrl }}" 
                         alt="{{ __('Receipt') }}" 
                         class="receipt-image shadow"
                         onclick="openImageModal(this.src)">
                    
                    @if($transfer->receipt_mime_type || $transfer->receipt_size)
                    <div class="mt-3 small text-muted">
                        @if($transfer->receipt_mime_type)
                            <span class="me-2">
                                <i class="fas fa-file me-1"></i> {{ $transfer->receipt_mime_type }}
                            </span>
                        @endif
                        @if($transfer->receipt_size)
                            <span>
                                <i class="fas fa-database me-1"></i> {{ number_format($transfer->receipt_size / 1024, 1) }} KB
                            </span>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @endif

        </div>

        {{-- 📋 Sidebar Column --}}
        <div class="col-lg-4">
            
            {{-- 👤 Payer/Student Card --}}
            <div class="card mb-4 border-start border-4 border-primary">
                <div class="card-header bg-light">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-user me-2"></i> {{ __('Payer Information') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-lg mx-auto mb-3">
                            {{ mb_substr($payerInfo['name'], 0, 1) }}
                        </div>
                        <h5 class="fw-bold mb-1">{{ $payerInfo['name'] }}</h5>
                        <span class="badge bg-secondary badge-pill small">
                            {{$transfer->payer->preferredCourse->title_ar}} - {{$transfer->payer->preferredInstance->created_at}} 
                        </span>
                    </div>
                    
                    <div class="list-group list-group-flush small">
                        @if($payerInfo['email'] && $payerInfo['email'] !== '-')
                        <a href="mailto:{{ $payerInfo['email'] }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-envelope me-2 text-muted"></i> {{ __('Email') }}</span>
                            <span class="text-truncate" style="max-width: 150px;">{{ $payerInfo['email'] }}</span>
                        </a>
                        @endif
                        
                        @if($payerInfo['phone'] && $payerInfo['phone'] !== '-')
                        <a href="tel:{{ $payerInfo['phone'] }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-phone me-2 text-muted"></i> {{ __('Phone') }}</span>
                            <span>{{ $payerInfo['phone'] }}</span>
                        </a>
                        @endif
                        
                        @if($transfer->payer?->student_code)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-id-card me-2 text-muted"></i> {{ __('Student Code') }}</span>
                            <span class="fw-bold">{{ $transfer->payer->student_code }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 🎯 Receiver Card --}}
            @if($transfer->receiver)
            <div class="card mb-4 border-start border-4 border-info">
                <div class="card-header bg-light">
                    <h6 class="m-0 fw-bold text-info">
                        <i class="fas fa-user-tie me-2"></i> {{ __('Receiver') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar bg-info">
                            {{ mb_substr($transfer->receiver->name ?? 'R', 0, 1) }}
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $transfer->receiver->name }}</h6>
                            @if($transfer->receiver->position)
                                <small class="text-muted">{{ $transfer->receiver->position }}</small>
                            @endif
                        </div>
                    </div>
                    
                    @if($transfer->receiver->email)
                    <a href="mailto:{{ $transfer->receiver->email }}" 
                       class="btn btn-sm btn-outline-info w-100">
                        <i class="fas fa-envelope me-1"></i> {{ __('Send Email') }}
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- 📒 Treasury Entry Card --}}
            @if($transfer->entered_treasury && $transfer->treasuryEntry)
            <div class="card mb-4 border-start border-4 border-success">
                <div class="card-header bg-light">
                    <h6 class="m-0 fw-bold text-success">
                        <i class="fas fa-book me-2"></i> {{ __('Treasury Entry') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="info-label">{{ __('Entry ID') }}</span>
                        <div class="fw-bold">#{{ Str::limit($transfer->treasuryEntry->id, 10) }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="info-label">{{ __('Type') }}</span>
                        <div>
                            <span class="badge bg-success badge-pill">
                                <i class="fas fa-arrow-down me-1"></i>
                                {{ __('entry_types.' . $transfer->treasuryEntry->entry_type) ?? $transfer->treasuryEntry->entry_type }}
                            </span>
                        </div>
                    </div>
                    
                    @if($transfer->treasuryEntry->notes)
                    <div class="mb-3">
                        <span class="info-label">{{ __('Notes') }}</span>
                        <p class="mb-0 small bg-light p-2 rounded">
                            {{ $transfer->treasuryEntry->notes }}
                        </p>
                    </div>
                    @endif
                    
                    <a href="{{ route('admin.treasury-entries.show', $transfer->treasuryEntry->id) }}" 
                       class="btn btn-sm btn-outline-success w-100">
                        <i class="fas fa-eye me-1"></i> {{ __('View Entry') }}
                    </a>
                </div>
            </div>
            @endif

            {{-- 🕐 Timeline / Audit Trail --}}
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-history me-2"></i> {{ __('Activity Timeline') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="small text-muted">
                                {{ $transfer->created_at?->format('Y-m-d H:i') }}
                            </div>
                            <div class="fw-bold">{{ __('Transfer Created') }}</div>
                            <small class="text-muted">
                                {{ __('By') }}: {{ $transfer->creator?->name ?? '—' }}
                            </small>
                        </div>
                        
                        @if($transfer->transferred_at)
                        <div class="timeline-item completed">
                            <div class="small text-muted">
                                {{ $transfer->transferred_at?->format('Y-m-d H:i') }}
                            </div>
                            <div class="fw-bold">{{ __('Transfer Executed') }}</div>
                        </div>
                        @endif
                        
                        @if($transfer->entered_treasury && $transfer->treasury_confirmed_at)
                        <div class="timeline-item completed">
                            <div class="small text-muted">
                                {{ $transfer->treasury_confirmed_at?->format('Y-m-d H:i') }}
                            </div>
                            <div class="fw-bold">{{ __('Treasury Confirmed') }}</div>
                        </div>
                        @endif
                        
                        @if($transfer->updated_at != $transfer->created_at)
                        <div class="timeline-item">
                            <div class="small text-muted">
                                {{ $transfer->updated_at?->format('Y-m-d H:i') }}
                            </div>
                            <div class="fw-bold">{{ __('Last Updated') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ⚙️ Technical Info --}}
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-code me-2"></i> {{ __('Technical Info') }}
                    </h6>
                </div>
                <div class="card-body small">
                    <div class="row g-2">
                        <div class="col-6 text-muted">{{ __('ID') }}</div>
                        <div class="col-6 text-break">{{ $transfer->id }}</div>
                        
                        <div class="col-6 text-muted">{{ __('Created') }}</div>
                        <div class="col-6">{{ $transfer->created_at?->format('Y-m-d') }}</div>
                        
                        @if($transfer->meta_data)
                        <div class="col-12 mt-2">
                            <button class="btn btn-sm btn-outline-secondary w-100" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#metaData">
                                <i class="fas fa-json me-1"></i> {{ __('View Meta Data') }}
                            </button>
                            <div class="collapse mt-2" id="metaData">
                                <pre class="bg-light p-2 rounded small mb-0" style="max-height: 200px; overflow: auto;">
{{ json_encode($transfer->meta_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                </pre>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ✅ Treasury Confirmation Modal --}}
@can('confirm_treasury_entry')
<div class="modal fade" id="confirmTreasuryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('accounting.transferred-funds.confirm-treasury', $transfer->id) }}" 
                  method="POST">
                @csrf
                @method('PATCH')
                
                <div class="modal-header bg-gradient-success text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-check-circle me-2"></i> {{ __('Confirm Treasury Entry') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-light border mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('Amount') }}</span>
                            <span class="fw-bold text-success">
                                {{ number_format($transfer->amount, 2) }} {{ $transfer->currency }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">{{ __('From') }}</span>
                            <span class="fw-bold">
                                {{ $transfer->fromWallet?->name_ar ?? $transfer->fromWallet?->name_en ?? '—' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            {{ __('Treasury') }} <span class="text-danger">*</span>
                        </label>
                        <select name="treasury_id" class="form-select" required>
                            <option value="" selected disabled>{{ __('Select Treasury') }}</option>
                            @foreach($treasuries ?? [] as $treasury)
                                <option value="{{ $treasury->id }}">
                                    {{ $treasury->name_ar ?? $treasury->name_en }}
                                    @if($treasury->account_number) - {{ $treasury->account_number }} @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('Entry Notes') }}</label>
                        <textarea name="entry_notes" 
                                  class="form-control" 
                                  rows="3" 
                                  placeholder="{{ __('Optional notes for this treasury entry...') }}"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i> {{ __('Confirm & Add to Treasury') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

{{-- 🔍 Image Preview Modal --}}
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <button type="button" 
                        class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" 
                        data-bs-dismiss="modal"></button>
                <img src="" id="modalImage" class="img-fluid rounded shadow" alt="{{ __('Receipt') }}">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Image modal functionality
    function openImageModal(src) {
        document.getElementById('modalImage').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }
    
    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-danger)');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
    
    // Confirm before treasury action
    document.querySelector('#confirmTreasuryModal form')?.addEventListener('submit', function(e) {
        if (!confirm('{{ __('Are you sure you want to confirm this treasury entry?') }}')) {
            e.preventDefault();
        }
    });
</script>
@endpush