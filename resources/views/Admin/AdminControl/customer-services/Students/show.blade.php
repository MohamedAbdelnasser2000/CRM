@extends('layouts.Dashboard')

@section('title', 'تفاصيل الطالب')

@section('content')
<div class="container-fluid px-4">
    <!-- رأس الصفحة وأزرار الإجراءات -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">ملف الطالب: {{ $student->lead->full_name ?? 'غير متاح' }}</h1>
        <div>
            <a href="{{ route('customer-services.students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> عودة
            </a>
            @if($student->lead)
                <a href=" " class="btn btn-info text-white">
                    <i class="fas fa-user me-1"></i> ملف العميل (Lead)
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- القسم الأيمن: البيانات الأساسية للطالب -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0"><i class="fas fa-user-graduate me-2"></i>البيانات الأساسية</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">الاسم الكامل</label>
                        <p class="mb-0 fw-bold">{{ $student->lead->full_name ?? 'غير متاح' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">رقم الهاتف</label>
                        <p class="mb-0">
                            <a href="tel:{{ $student->lead->phone }}" class="text-decoration-none">
                                {{ $student->lead->phone ?? 'غير متاح' }}
                            </a>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">البريد الإلكتروني</label>
                        <p class="mb-0">
                            <a href="mailto:{{ $student->lead->email }}" class="text-decoration-none">
                                {{ $student->lead->email ?? 'غير متاح' }}
                            </a>
                        </p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted small">الجامعة</label>
                        <p class="mb-0">{{ $student->lead->university ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">الكلية</label>
                        <p class="mb-0">{{ $student->lead->faculty ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">التخصص</label>
                        <p class="mb-0">{{ $student->lead->major ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">الفرقة الدراسية</label>
                        <p class="mb-0">{{ $student->lead->academic_year ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- القسم الأيسر: ملخص الالتحاق والدفع -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0"><i class="fas fa-book me-2"></i>الالتحاق والكورسات</h6>
                </div>
                <div class="card-body">
                    @if($student->enrollments->count() > 0)
                        @foreach($student->enrollments as $enrollment)
                            @php
                                // ✅ منطق الحساب: الخصم أولاً ثم السعر الأصلي
                                $coursePrice = $enrollment->courseInstance->discounted_price ?? $enrollment->courseInstance->price ?? 0;
                                $paidAmount = $enrollment->paid_amount ?? 0;
                                $remainingAmount = $coursePrice - $paidAmount;
                            @endphp

                            <div class="border rounded p-3 mb-3 bg-light">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold mb-1">
                                            {{ $enrollment->courseInstance->course->title_ar ?? 'اسم الكورس' }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            من {{ $enrollment->courseInstance->start_date ?? 'غير محدد' }} 
                                            إلى {{ $enrollment->courseInstance->end_date ?? 'غير محدد' }}
                                        </small>
                                    </div>
                                    <span class="badge bg-{{ $enrollment->enrollment_status === 'active' ? 'success' : 'secondary' }}">
                                        {{ $enrollment->enrollment_status }}
                                    </span>
                                </div>

                                <!-- ملخص مالي سريع -->
                                <div class="row g-2 mb-3">
                                    <div class="col-md-4">
                                        <div class="p-2 bg-white rounded border">
                                            <small class="text-muted d-block">سعر الكورس</small>
                                            <span class="fw-bold">
                                                {{ number_format($coursePrice) }} ج.م
                                                @if($enrollment->courseInstance->discounted_price && $enrollment->courseInstance->price > $enrollment->courseInstance->discounted_price)
                                                    <small class="text-decoration-line-through text-muted ms-1">{{ number_format($enrollment->courseInstance->price) }}</small>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-2 bg-white rounded border">
                                            <small class="text-muted d-block">المدفوع</small>
                                            <span class="fw-bold text-success">{{ number_format($paidAmount) }} ج.م</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-2 bg-white rounded border">
                                            <small class="text-muted d-block">المتبقي</small>
                                            <span class="fw-bold text-danger">{{ number_format($remainingAmount) }} ج.م</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- تفاصيل خطة السداد -->
                                @if($enrollment->financialPlan)
                                    <div class="card border-primary mb-3">
                                        <div class="card-header bg-primary text-white py-2">
                                            <h6 class="m-0"><i class="fas fa-file-invoice-dollar me-2"></i>خطة السداد: {{ $enrollment->financialPlan->paymentPolicy->name ?? 'غير محدد' }}</h6>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-hover mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>تاريخ الاستحقاق</th>
                                                            <th>المبلغ</th>
                                                            <th>الحالة</th>
                                                            <th>تاريخ السداد</th>
                                                            <th>ملاحظات</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($enrollment->financialPlan->installments as $index => $installment)
                                                            @php
                                                                $isOverdue = $installment->status === 'pending' && \Carbon\Carbon::parse($installment->due_date)->isPast();
                                                                $rowClass = $isOverdue ? 'table-danger' : '';
                                                            @endphp
                                                            <tr class="{{ $rowClass }}">
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>
                                                                    {{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }}
                                                                    @if($isOverdue)
                                                                        <span class="badge bg-danger ms-1">متأخر</span>
                                                                    @endif
                                                                </td>
                                                                <td class="fw-bold">{{ number_format($installment->amount, 2) }} ج.م</td>
                                                                <td>
                                                                    @if($installment->status === 'paid')
                                                                        <span class="badge bg-success">تم السداد</span>
                                                                    @elseif($installment->status === 'pending')
                                                                        <span class="badge bg-warning text-dark">انتظار</span>
                                                                    @elseif($installment->status === 'overdue')
                                                                        <span class="badge bg-danger">متأخر</span>
                                                                    @elseif($installment->status === 'waived')
                                                                        <span class="badge bg-info">معفى</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($installment->paid_at)
                                                                        {{ \Carbon\Carbon::parse($installment->paid_at)->format('Y-m-d') }}
                                                                    @else
                                                                        -
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($installment->notes)
                                                                        <button class="btn btn-sm btn-link p-0" 
                                                                                data-bs-toggle="tooltip" 
                                                                                title="{{ $installment->notes }}">
                                                                            <i class="fas fa-info-circle"></i>
                                                                        </button>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="6" class="text-center text-muted py-3">لا توجد أقساط مسجلة</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                    <tfoot class="table-light fw-bold">
                                                        <tr>
                                                            <td colspan="2" class="text-end">الإجمالي:</td>
                                                            <td>{{ number_format($enrollment->financialPlan->installments->sum('amount'), 2) }} ج.م</td>
                                                            <td colspan="3">
                                                                <small class="text-muted">
                                                                    تم تحصيل: {{ number_format($enrollment->financialPlan->total_paid ?? 0, 2) }} ج.م
                                                                </small>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        لم يتم تحديد خطة سداد لهذا الالتحاق بعد.
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            الطالب غير ملتحق بأي كورسات حالياً.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- سجل المكالمات (اختياري) -->
    @if($callRecords && $callRecords->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h6 class="m-0"><i class="fas fa-phone-alt me-2"></i>آخر المكالمات</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>المدة</th>
                                    <th>الموظف</th>
                                    <th>ملاحظات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($callRecords as $call)
                                <tr>
                                    <td>{{ $call->ended_at ? \Carbon\Carbon::parse($call->ended_at)->format('Y-m-d H:i') : '-' }}</td>
                                    <td>{{ $call->duration ?? '-' }}</td>
                                    <td>{{ $call->agent->first_name ?? '' }} {{ $call->agent->last_name ?? '' }}</td>
                                    <td>{{ Str::limit($call->notes, 50) ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush
@endsection