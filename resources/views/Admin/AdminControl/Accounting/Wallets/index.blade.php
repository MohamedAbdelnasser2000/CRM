@extends('layouts.Dashboard')

@section('title', 'إدارة المحافظ والبنوك')

@section('styles')
<style>
    .wallet-card {
        border-left: 4px solid #4e73df;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .wallet-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .wallet-card.bank { border-left-color: #4e73df; }
    .wallet-card.wallet { border-left-color: #1cc88a; }
    .wallet-card.cash { border-left-color: #f6c23e; }
    .wallet-card.credit_card { border-left-color: #e74a3b; }
    
    .stats-card {
        border-radius: 0.5rem;
        border-left: 4px solid;
        transition: transform 0.2s;
    }
    .stats-card:hover {
        transform: translateY(-3px);
    }
    .stats-card.primary { border-left-color: #4e73df; }
    .stats-card.success { border-left-color: #1cc88a; }
    .stats-card.warning { border-left-color: #f6c23e; }
    .stats-card.danger { border-left-color: #e74a3b; }
    .stats-card.info { border-left-color: #36b9cc; }
    
    .balance-badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: white;
        border-radius: 2rem;
        display: inline-block;
    }
    
    .type-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .type-icon.bank { background: rgba(78, 115, 223, 0.1); color: #4e73df; }
    .type-icon.wallet { background: rgba(28, 200, 138, 0.1); color: #1cc88a; }
    .type-icon.cash { background: rgba(246, 194, 62, 0.1); color: #f6c23e; }
    .type-icon.credit_card { background: rgba(231, 74, 59, 0.1); color: #e74a3b; }
    
    .default-badge {
        background: #ffd700;
        color: #000;
        font-size: 0.75rem;
        padding: 0.2rem 0.5rem;
        border-radius: 1rem;
        font-weight: bold;
    }
    
    .search-box {
        max-width: 350px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-wallet me-2 text-primary"></i>
                إدارة المحافظ والبنوك
            </h1>
            <p class="text-muted small mb-0 mt-1">
                تتبع وإدارة جميع الحسابات البنكية والمحافظ الإلكترونية والخزائن
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('accounting.wallets.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> إضافة محفظة جديدة
            </a>
            <a href="{{ route('accounting.wallets.export', request()->query()) }}" 
               class="btn btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> تصدير
            </a>
            <a href="{{ route('accounting.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> لوحة التحكم
            </a>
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

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- بطاقات الإحصائيات -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stats-card primary shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">إجمالي المحافظ</p>
                            <h4 class="mb-0 fw-bold">{{ $stats['total'] ?? 0 }}</h4>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-wallet text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card success shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">محافظ نشطة</p>
                            <h4 class="mb-0 fw-bold">{{ $stats['active'] ?? 0 }}</h4>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card warning shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">محافظ غير نشطة</p>
                            <h4 class="mb-0 fw-bold">{{ $stats['inactive'] ?? 0 }}</h4>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-times-circle text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card info shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">إجمالي الأرصدة</p>
                            <h4 class="mb-0 fw-bold">{{ number_format($stats['total_balance'] ?? 0, 2) }} ج.م</h4>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-coins text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- بطاقات إضافية لأنواع المحافظ -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="type-icon bank">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">حسابات بنكية</p>
                            <h5 class="mb-0 fw-bold">{{ $stats['banks'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="type-icon wallet">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">محافظ إلكترونية</p>
                            <h5 class="mb-0 fw-bold">{{ $stats['wallets'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="type-icon cash">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">خزائن كاش</p>
                            <h5 class="mb-0 fw-bold">{{ $stats['cash'] ?? 0 }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="type-icon credit_card">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">بطاقات ائتمان</p>
                            <h5 class="mb-0 fw-bold">0</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- شريط البحث والفلترة -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('accounting.wallets.index') }}" 
                  class="row g-3 align-items-end">
                
                <div class="col-md-4">
                    <label class="form-label small text-muted">البحث</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="اسم المحفظة، رقم الحساب، IBAN..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small text-muted">النوع</label>
                    <select name="type" class="form-select">
                        <option value="">جميع الأنواع</option>
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small text-muted">الحالة</label>
                    <select name="is_active" class="form-select">
                        <option value="">الكل</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>نشط</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small text-muted">العملة</label>
                    <select name="currency" class="form-select">
                        <option value="">جميع العملات</option>
                        @foreach($currencies as $currency)
                            <option value="{{ $currency }}" {{ request('currency') == $currency ? 'selected' : '' }}>
                                {{ $currency }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter me-1"></i> بحث
                    </button>
                    <a href="{{ route('accounting.wallets.index') }}" 
                       class="btn btn-outline-secondary"
                       title="إعادة تعيين الفلاتر">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- جدول المحافظ -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-list me-2"></i>
                قائمة المحافظ ({{ $wallets->count() }})
            </h6>
            <div class="d-flex gap-2 align-items-center">
                <button type="button" 
                        class="btn btn-sm btn-outline-secondary"
                        onclick="location.reload()"
                        title="تحديث البيانات">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <form action="{{ route('accounting.wallets.stats.refresh') }}" 
                      method="POST" 
                      class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-info" title="تحديث الإحصائيات">
                        <i class="fas fa-chart-line"></i>
                    </button>
                </form>
                <span class="badge bg-light text-dark border">
                    صفحة {{ $wallets->currentPage() }} من {{ $wallets->lastPage() }}
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($wallets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th>المحفظة</th>
                                <th>النوع</th>
                                <th>رقم الحساب/المحفظة</th>
                                <th>العملة</th>
                                <th>الرصيد الحالي</th>
                                <th>الحالة</th>
                                <th class="text-center" style="width: 200px;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($wallets as $index => $wallet)
                                <tr class="{{ !$wallet->is_active ? 'table-light opacity-75' : '' }}">
                                    <td class="ps-4 fw-bold text-muted">
                                        {{ ($wallets->currentPage() - 1) * $wallets->perPage() + $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="type-icon {{ $wallet->type }}">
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
                                                <div class="fw-bold">
                                                    {{ $wallet->name_ar }}
                                                    @if($wallet->is_default)
                                                        <span class="default-badge ms-1">افتراضي</span>
                                                    @endif
                                                </div>
                                                @if($wallet->name_en)
                                                    <small class="text-muted">{{ $wallet->name_en }}</small>
                                                @endif
                                                @if($wallet->branch_name)
                                                    <br><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>{{ $wallet->branch_name }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $wallet->type === 'bank' ? 'primary' : ($wallet->type === 'wallet' ? 'success' : ($wallet->type === 'cash' ? 'warning' : 'danger')) }}">
                                            {{ $types[$wallet->type] ?? $wallet->type }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($wallet->account_number)
                                            <small class="text-muted"><i class="fas fa-hashtag me-1"></i>{{ $wallet->account_number }}</small>
                                        @elseif($wallet->wallet_number)
                                            <small class="text-muted"><i class="fas fa-mobile me-1"></i>{{ $wallet->wallet_number }}</small>
                                        @elseif($wallet->iban)
                                            <small class="text-muted"><i class="fas fa-id-card me-1"></i>{{ $wallet->iban }}</small>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $wallet->currency }}</span>
                                    </td>
                                    <td>
                                        <span class="balance-badge">
                                            {{ number_format($wallet->current_balance, 2) }} {{ $wallet->currency }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($wallet->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>نشط
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle me-1"></i>غير نشط
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- عرض -->
                                            <a href="{{ route('accounting.wallets.show', $wallet->id) }}" 
                                               class="btn btn-sm btn-outline-info"
                                               title="عرض التفاصيل">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- تعديل -->
                                            <a href="{{ route('accounting.wallets.edit', $wallet->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- قائمة الإجراءات -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" 
                                                        data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if(!$wallet->is_default)
                                                    <li>
                                                        <form action="{{ route('accounting.wallets.set-default', $wallet->id) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="fas fa-star me-2"></i>تعيين كافتراضي
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    
                                                    <li>
                                                        <form action="{{ route('accounting.wallets.toggle-status', $wallet->id) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="fas fa-{{ $wallet->is_active ? 'ban' : 'check' }} me-2"></i>
                                                                {{ $wallet->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                    
                                                    <li><hr class="dropdown-divider"></li>
                                                    
                                                    <li>
                                                        <button class="dropdown-item text-danger" 
                                                                type="button"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteModal{{ $wallet->id }}">
                                                            <i class="fas fa-trash me-2"></i>حذف
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- مودال الحذف -->
                                <div class="modal fade" id="deleteModal{{ $wallet->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="{{ route('accounting.wallets.destroy', $wallet->id) }}" 
                                                  method="POST">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- الترقيم (Pagination) -->
                <div class="card-footer bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            عرض {{ $wallets->firstItem() }} إلى {{ $wallets->lastItem() }} 
                            من أصل {{ $wallets->total() }} نتيجة
                        </small>
                        <div class="d-flex">
                            {{ $wallets->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
                
            @else
                <!-- حالة عدم وجود نتائج -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-wallet fa-3x text-muted opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-2">لا توجد محافظ</h5>
                    <p class="text-muted small mb-4">
                        @if(request('search') || request('type') || request('is_active'))
                            لم يتم العثور على محافظ تطابق معايير البحث.<br>
                            <a href="{{ route('accounting.wallets.index') }}" 
                               class="text-primary text-decoration-none">
                                <i class="fas fa-undo me-1"></i>إعادة تعيين الفلاتر
                            </a>
                        @else
                            لم يتم إضافة أي محافظ بعد.
                        @endif
                    </p>
                    <a href="{{ route('accounting.wallets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>إضافة محفظة جديدة
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'top',
            trigger: 'hover'
        });
    });

    // تأكيد قبل إلغاء التفعيل
    document.querySelectorAll('form[action*="toggle-status"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const isActive = this.querySelector('button').textContent.includes('إلغاء التفعيل');
            if (isActive && !confirm('هل أنت متأكد من إلغاء تفعيل هذه المحفظة؟\n\nلن تظهر في القوائم المنسدلة بعد ذلك.')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection