@extends('layouts.Dashboard')

@section('title', 'تفاصيل المحفظة: ' . $wallet->name_ar)

@section('styles')
<style>
    .wallet-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border-radius: 0.75rem;
        color: white;
        padding: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .wallet-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .wallet-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -20%;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .wallet-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    .balance-card {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        color: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }
    .balance-card .amount {
        font-size: 2rem;
        font-weight: bold;
        margin: 0.5rem 0;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat-box {
        background: white;
        border-radius: 0.5rem;
        padding: 1rem;
        text-align: center;
        border: 1px solid #e3e6f0;
        transition: transform 0.2s;
    }
    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.1);
    }
    .stat-box .value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #4e73df;
    }
    .stat-box .label {
        font-size: 0.85rem;
        color: #6c757d;
    }
    .stat-box.incoming .value { color: #1cc88a; }
    .stat-box.outgoing .value { color: #e74a3b; }
    .stat-box.net .value { color: #36b9cc; }
    
    .transaction-table th {
        background: #f8f9fc;
        font-weight: 600;
        border-top: none;
    }
    .transaction-row {
        cursor: pointer;
        transition: background 0.2s;
    }
    .transaction-row:hover {
        background: #f8f9fc;
    }
    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        font-weight: 500;
    }
    .status-completed { background: #d4edda; color: #155724; }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .status-refunded { background: #cce5ff; color: #004085; }
    .status-failed { background: #e2e3e5; color: #383d41; }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #6c757d;
        font-weight: 500;
    }
    .info-value {
        font-weight: 600;
        color: #2e3444;
    }
    
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        border: none;
        padding: 0.75rem 1.5rem;
    }
    .nav-tabs .nav-link.active {
        color: #4e73df;
        background: transparent;
        border-bottom: 3px solid #4e73df !important;
        font-weight: 600;
    }
    
    .default-badge {
        background: linear-gradient(135deg, #ffd700, #ffc107);
        color: #000;
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .action-btn:hover {
        transform: scale(1.1);
    }
    
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .type-badge.bank { background: rgba(78, 115, 223, 0.15); color: #4e73df; }
    .type-badge.wallet { background: rgba(28, 200, 138, 0.15); color: #1cc88a; }
    .type-badge.cash { background: rgba(246, 194, 62, 0.15); color: #f6c23e; }
    .type-badge.credit_card { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-wallet me-2 text-primary"></i>
                تفاصيل المحفظة
            </h1>
            <p class="text-muted small mb-0 mt-1">
                عرض كامل لمعلومات المحفظة وسجل التحويلات
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('accounting.wallets.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> عودة
            </a>
            @can('edit_wallets')
            <a href="{{ route('accounting.wallets.edit', $wallet->id) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> تعديل
            </a>
            @endcan
        </div>
    </div>

    <!-- رسائل التنبيه -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- رأس المحفظة -->
    <div class="wallet-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="wallet-icon">
                        @if($wallet->type === 'bank')
                            <i class="fas fa-university"></i>
                        @elseif($wallet->type === 'wallet')
                            <i class="fas fa-mobile-alt"></i>
                        @elseif($wallet->type === 'cash')
                            <i class="fas fa-money-bill-wave"></i>
                        @else
                            <i class="fas fa-credit-card"></i>
                        @endif
                    </div>
                    <div>
                        <h3 class="mb-1 fw-bold">
                            {{ $wallet->name_ar }}
                            @if($wallet->is_default)
                                <span class="default-badge ms-2">
                                    <i class="fas fa-star"></i> افتراضي
                                </span>
                            @endif
                        </h3>
                        @if($wallet->name_en)
                            <p class="mb-1 opacity-75">{{ $wallet->name_en }}</p>
                        @endif
                        <span class="type-badge {{ $wallet->type }}">
                            @if($wallet->type === 'bank')
                                <i class="fas fa-university"></i> حساب بنكي
                            @elseif($wallet->type === 'wallet')
                                <i class="fas fa-mobile-alt"></i> محفظة إلكترونية
                            @elseif($wallet->type === 'cash')
                                <i class="fas fa-money-bill-wave"></i> خزنة كاش
                            @else
                                <i class="fas fa-credit-card"></i> بطاقة ائتمان
                            @endif
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="balance-card">
                    <small class="opacity-75">الرصيد الحالي</small>
                    <div class="amount">
                        {{ number_format($wallet->current_balance, 2) }} {{ $wallet->currency }}
                    </div>
                    <small class="opacity-75">
                        @if($wallet->is_active)
                            <i class="fas fa-check-circle me-1"></i>نشط
                        @else
                            <i class="fas fa-times-circle me-1"></i>غير نشط
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات المحفظة -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات المحفظة
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">اسم صاحب الحساب</span>
                        <span class="info-value">{{ $wallet->account_holder_name ?? '-' }}</span>
                    </div>
                    @if($wallet->account_number)
                    <div class="info-row">
                        <span class="info-label">رقم الحساب</span>
                        <span class="info-value">{{ $wallet->account_number }}</span>
                    </div>
                    @endif
                    @if($wallet->iban)
                    <div class="info-row">
                        <span class="info-label">رقم الآيبان (IBAN)</span>
                        <span class="info-value">{{ $wallet->iban }}</span>
                    </div>
                    @endif
                    @if($wallet->wallet_number)
                    <div class="info-row">
                        <span class="info-label">رقم المحفظة</span>
                        <span class="info-value">{{ $wallet->wallet_number }}</span>
                    </div>
                    @endif
                    @if($wallet->branch_name)
                    <div class="info-row">
                        <span class="info-label">الفرع / الموقع</span>
                        <span class="info-value">{{ $wallet->branch_name }}</span>
                    </div>
                    @endif
                    <div class="info-row">
                        <span class="info-label">العملة</span>
                        <span class="info-value">{{ $wallet->currency }}</span>
                    </div>
                    @if($wallet->notes)
                    <div class="info-row">
                        <span class="info-label">ملاحظات</span>
                        <span class="info-value">{{ $wallet->notes }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-cog me-2"></i>
                        الإعدادات والمعلومات الإضافية
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">تاريخ الإنشاء</span>
                        <span class="info-value">{{ $wallet->created_at?->format('Y/m/d H:i') ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">آخر تحديث</span>
                        <span class="info-value">{{ $wallet->updated_at?->format('Y/m/d H:i') ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">أنشأ بواسطة</span>
                        <span class="info-value">{{ $wallet->creator->name ?? $wallet->creator->email ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">حالة المحفظة</span>
                        <span class="info-value">
                            @if($wallet->is_active)
                                <span class="badge bg-success">نشط</span>
                            @else
                                <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">محفظة افتراضية</span>
                        <span class="info-value">
                            @if($wallet->is_default)
                                <span class="badge bg-warning text-dark">نعم</span>
                            @else
                                <span class="badge bg-light text-dark">لا</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات المحفظة -->
    <div class="stats-grid">
        <div class="stat-box incoming">
            <div class="value">{{ number_format($stats['total_incoming'] ?? 0, 2) }}</div>
            <div class="label">إجمالي الوارد</div>
            <small class="text-muted">{{ $stats['incoming_count'] ?? 0 }} عملية</small>
        </div>
        <div class="stat-box outgoing">
            <div class="value">{{ number_format($stats['total_outgoing'] ?? 0, 2) }}</div>
            <div class="label">إجمالي الصادر</div>
            <small class="text-muted">{{ $stats['outgoing_count'] ?? 0 }} عملية</small>
        </div>
        <div class="stat-box net">
            <div class="value">{{ number_format($stats['net_flow'] ?? 0, 2) }}</div>
            <div class="label">صافي التدفق</div>
            <small class="text-muted">{{ $stats['net_flow'] >= 0 ? '↑ موجب' : '↓ سالب' }}</small>
        </div>
        <div class="stat-box">
            <div class="value">{{ $stats['incoming_count'] + $stats['outgoing_count'] ?? 0 }}</div>
            <div class="label">إجمالي العمليات</div>
            <small class="text-muted">كل التحويلات</small>
        </div>
    </div>

    <!-- سجل التحويلات -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <ul class="nav nav-tabs card-header-tabs" id="transactionsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" 
                            data-bs-target="#all" type="button" role="tab">
                        <i class="fas fa-list me-1"></i> جميع التحويلات
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="incoming-tab" data-bs-toggle="tab" 
                            data-bs-target="#incoming" type="button" role="tab">
                        <i class="fas fa-arrow-down text-success me-1"></i> الوارد
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="outgoing-tab" data-bs-toggle="tab" 
                            data-bs-target="#outgoing" type="button" role="tab">
                        <i class="fas fa-arrow-up text-danger me-1"></i> الصادر
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="transactionsTabContent">
                
                <!-- جميع التحويلات -->
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 transaction-table">
                            <thead>
                                <tr>
                                    <th class="ps-4">التاريخ</th>
                                    <th>نوع التحويل</th>
                                    <th>من / إلى</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th class="text-end pe-4">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $allTransfers = collect([
                                        ...$wallet->incomingTransfers->map(fn($t) => ['transfer' => $t, 'direction' => 'in']),
                                        ...$wallet->outgoingTransfers->map(fn($t) => ['transfer' => $t, 'direction' => 'out'])
                                    ])->sortByDesc(fn($item) => $item['transfer']->transferred_at ?? $item['transfer']->created_at)->take(20);
                                @endphp
                                
                                @forelse($allTransfers as $item)
                                    @php $t = $item['transfer']; $dir = $item['direction']; @endphp
                                    <tr class="transaction-row" onclick="window.location='{{ route('accounting.transferred-funds.show', $t->id) }}'">
                                        <td class="ps-4">
                                            {{ $t->transferred_at?->format('Y/m/d') ?? $t->created_at?->format('Y/m/d') ?? '-' }}
                                            <br><small class="text-muted">{{ $t->transferred_at?->format('H:i') ?? '' }}</small>
                                        </td>
                                        <td>
                                            @if($dir === 'in')
                                                <span class="badge bg-success bg-opacity-10 text-success">
                                                    <i class="fas fa-arrow-down me-1"></i>وارد
                                                </span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger">
                                                    <i class="fas fa-arrow-up me-1"></i>صادر
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($dir === 'in')
                                                <small class="text-muted">من: {{ $t->payer?->name ?? $t->payer?->full_name ?? 'غير معروف' }}</small>
                                            @else
                                                <small class="text-muted">إلى: {{ $t->payer?->name ?? $t->payer?->full_name ?? 'غير معروف' }}</small>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            {{ number_format($t->amount, 2) }} {{ $t->currency }}
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match($t->status) {
                                                    'completed' => 'status-completed',
                                                    'pending' => 'status-pending',
                                                    'cancelled' => 'status-cancelled',
                                                    'refunded' => 'status-refunded',
                                                    'failed' => 'status-failed',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="status-badge {{ $badgeClass }}">
                                                {{ $t->status }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('accounting.transferred-funds.show', $t->id) }}" 
                                               class="btn btn-sm btn-outline-info action-btn"
                                               title="عرض التفاصيل"
                                               onclick="event.stopPropagation()">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                                            لا توجد تحويلات مسجلة لهذه المحفظة
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- التحويلات الواردة -->
                <div class="tab-pane fade" id="incoming" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 transaction-table">
                            <thead>
                                <tr>
                                    <th class="ps-4">التاريخ</th>
                                    <th>المصدر</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th class="text-end pe-4">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($wallet->incomingTransfers as $transfer)
                                    <tr class="transaction-row" onclick="window.location='{{ route('accounting.transferred-funds.show', $transfer->id) }}'">
                                        <td class="ps-4">
                                            {{ $transfer->transferred_at?->format('Y/m/d') ?? $transfer->created_at?->format('Y/m/d') ?? '-' }}
                                        </td>
                                        <td>{{ $transfer->payer?->name ?? $transfer->payer?->full_name ?? 'غير معروف' }}</td>
                                        <td class="fw-bold text-success">+{{ number_format($transfer->amount, 2) }} {{ $transfer->currency }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $transfer->status }}">{{ $transfer->status }}</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('accounting.transferred-funds.show', $transfer->id) }}" 
                                               class="btn btn-sm btn-outline-info action-btn"
                                               onclick="event.stopPropagation()">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            لا توجد تحويلات واردة
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- التحويلات الصادرة -->
                <div class="tab-pane fade" id="outgoing" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 transaction-table">
                            <thead>
                                <tr>
                                    <th class="ps-4">التاريخ</th>
                                    <th>الوجهة</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th class="text-end pe-4">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($wallet->outgoingTransfers as $transfer)
                                    <tr class="transaction-row" onclick="window.location='{{ route('accounting.transferred-funds.show', $transfer->id) }}'">
                                        <td class="ps-4">
                                            {{ $transfer->transferred_at?->format('Y/m/d') ?? $transfer->created_at?->format('Y/m/d') ?? '-' }}
                                        </td>
                                        <td>{{ $transfer->payer?->name ?? $transfer->payer?->full_name ?? 'غير معروف' }}</td>
                                        <td class="fw-bold text-danger">-{{ number_format($transfer->amount, 2) }} {{ $transfer->currency }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $transfer->status }}">{{ $transfer->status }}</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('accounting.transferred-funds.show', $transfer->id) }}" 
                                               class="btn btn-sm btn-outline-info action-btn"
                                               onclick="event.stopPropagation()">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            لا توجد تحويلات صادرة
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- أزرار الإجراءات -->
    @can('edit_wallets')
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-tools me-2 text-primary"></i>
                إجراءات سريعة
            </h6>
            <div class="d-flex flex-wrap gap-2">
                @if(!$wallet->is_default)
                <form action="{{ route('accounting.wallets.set-default', $wallet->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning" 
                            onclick="return confirm('هل أنت متأكد من تعيين هذه المحفظة كافتراضية؟')">
                        <i class="fas fa-star me-1"></i>تعيين كافتراضية
                    </button>
                </form>
                @endif
                
                <form action="{{ route('accounting.wallets.toggle-status', $wallet->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-{{ $wallet->is_active ? 'outline-secondary' : 'outline-success' }}"
                            onclick="return confirm('هل أنت متأكد من {{ $wallet->is_active ? 'إلغاء تفعيل' : 'تفعيل' }} هذه المحفظة؟')">
                        <i class="fas fa-{{ $wallet->is_active ? 'ban' : 'check' }} me-1"></i>
                        {{ $wallet->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                    </button>
                </form>
                
                @can('delete_wallets')
                <button type="button" class="btn btn-outline-danger" 
                        data-bs-toggle="modal" 
                        data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-1"></i>حذف
                </button>
                @endcan
            </div>
        </div>
    </div>
    @endcan

</div>

<!-- مودال الحذف -->
@can('delete_wallets')
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('accounting.wallets.destroy', $wallet->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        تأكيد الحذف
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>هل أنت متأكد من حذف المحفظة <strong>"{{ $wallet->name_ar }}"</strong>؟</p>
                    <div class="alert alert-warning small mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        لا يمكن حذف المحفظة إذا كانت تحتوي على تحويلات مرتبطة.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل التبويبات
    const triggerTabList = [].slice.call(document.querySelectorAll('#transactionsTab button'));
    triggerTabList.forEach(triggerEl => {
        const tabTrigger = new bootstrap.Tab(triggerEl);
        triggerEl.addEventListener('click', event => {
            event.preventDefault();
            tabTrigger.show();
        });
    });

    // تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'top',
            trigger: 'hover'
        });
    });

    // تأكيد قبل تغيير الحالة
    document.querySelectorAll('form[action*="toggle-status"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const isActive = this.querySelector('button').textContent.includes('إلغاء التفعيل');
            if (!confirm(`هل أنت متأكد من ${isActive ? 'إلغاء تفعيل' : 'تفعيل'} هذه المحفظة؟`)) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection