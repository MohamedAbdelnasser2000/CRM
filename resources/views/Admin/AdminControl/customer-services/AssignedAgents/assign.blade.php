@extends('layouts.Dashboard')

@section('title', 'تعيين موظف لكورس: ' . ($courseInstance->course->title_ar ?? $courseInstance->course->title_en ?? ''))

@section('styles')
<style>
    .course-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border-radius: 0.75rem;
        color: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .course-stats {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .stat-item {
        background: rgba(255,255,255,0.15);
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        text-align: center;
        min-width: 120px;
    }
    .stat-item .value {
        font-size: 1.25rem;
        font-weight: bold;
        display: block;
    }
    .stat-item .label {
        font-size: 0.75rem;
        opacity: 0.9;
    }
    .assigned-agents-list {
        background: #f8f9fc;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .assigned-agent-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        padding: 0.4rem 0.8rem;
        border-radius: 2rem;
        border: 1px solid #e3e6f0;
        margin: 0.25rem;
    }
    .form-footer {
        background: #f8f9fc;
        padding: 1rem;
        border-radius: 0 0 0.5rem 0.5rem;
        margin: 0 -1rem -1rem;
    }
    .agent-select-wrapper {
        position: relative;
    }
    .agent-select-wrapper select {
        padding-right: 2.5rem;
        font-size: 1rem;
    }
    .agent-select-wrapper::after {
        content: '▼';
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 0.75rem;
        pointer-events: none;
    }
    .agent-option {
        padding: 0.5rem;
    }
    .agent-option small {
        color: #6c757d;
        display: block;
        margin-top: 0.25rem;
    }
    .no-agents {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
        background: #f8f9fc;
        border-radius: 0.5rem;
    }
    .no-agents i {
        font-size: 3rem;
        opacity: 0.3;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-plus me-2 text-primary"></i>
                تعيين موظف لكورس
            </h1>
            <p class="text-muted small mb-0 mt-1">
                اختر موظف خدمة العملاء المسؤول عن متابعة طلاب هذا الكورس
            </p>
        </div>
        <div>
            <a href="{{ route('customer-services.AssignedAgents.show', $courseInstance->id) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> عودة للتفاصيل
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- معلومات الكورس -->
    <div class="course-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    @if($courseInstance->course->image)
                        <img src="{{ asset('storage/' . $courseInstance->course->image) }}" 
                             alt="course" 
                             class="rounded shadow" 
                             style="width: 80px; height: 80px; object-fit: cover; border: 3px solid rgba(255,255,255,0.3);">
                    @else
                        <div class="bg-white bg-opacity-20 rounded d-flex align-items-center justify-content-center shadow" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    @endif
                    <div>
                        <h4 class="mb-1 fw-bold">
                            {{ $courseInstance->course->title_ar ?? $courseInstance->course->title_en ?? 'بدون عنوان' }}
                        </h4>
                        @if($courseInstance->course->title_en && $courseInstance->course->title_ar)
                            <p class="mb-0 opacity-75 small">{{ $courseInstance->course->title_en }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="course-stats justify-content-md-end">
                    <div class="stat-item">
                        <span class="value">
                            {{ $courseInstance->enrollments()->count() }}
                        </span>
                        <span class="label">طالب ملتحق</span>
                    </div>
                    <div class="stat-item">
                        <span class="value">
                            {{ \Carbon\Carbon::parse($courseInstance->start_date)->format('M d') }}
                        </span>
                        <span class="label">تاريخ البداية</span>
                    </div>
                    <div class="stat-item">
                        <span class="value">
                            {{ \Carbon\Carbon::parse($courseInstance->end_date)->format('M d') }}
                        </span>
                        <span class="label">تاريخ النهاية</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الموظفين المعينين حالياً -->
    @if($courseInstance->agents->count() > 0)
        <div class="assigned-agents-list">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-users me-2 text-primary"></i>
                الموظفين المعينين حالياً على هذا الكورس
            </h6>
            <div class="d-flex flex-wrap">
                @foreach($courseInstance->agents as $agent)
                    <div class="assigned-agent-badge">
                        <i class="fas fa-user-circle text-primary"></i>
                        <span>{{ $agent->first_name }} {{ $agent->last_name }}</span>
                        <small class="text-muted">•</small>
                        <small>{{ $agent->email }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- نموذج اختيار الموظف -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-search me-2"></i>
                اختر موظف للتعين
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('customer-services.AssignedAgents.assign.store', $courseInstance->id) }}" 
                  method="POST" 
                  id="assignForm">
                @csrf
                
                <!-- قائمة منسدلة لاختيار الموظف -->
                <div class="mb-4">
                    <label for="agent_id" class="form-label fw-bold">
                        موظف خدمة العملاء <span class="text-danger">*</span>
                    </label>
                    
                    @if($availableAgents->count() > 0)
                        <div class="agent-select-wrapper">
                            <select name="agent_id" 
                                    id="agent_id" 
                                    class="form-select @error('agent_id') is-invalid @enderror"
                                    required>
                                <option value="">-- اختر موظف --</option>
                                @foreach($availableAgents as $agent)
                                    <option value="{{ $agent->uuid }}" 
                                            {{ old('agent_id') == $agent->uuid ? 'selected' : '' }}>
                                        {{ $agent->first_name }} {{ $agent->last_name }} - {{ $agent->email }}
                                        @if($agent->phone) | {{ $agent->phone }}@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('agent_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    @else
                        <div class="no-agents">
                            <i class="fas fa-user-slash"></i>
                            <h6 class="mb-2">لا يوجد موظفين متاحين للتعين</h6>
                            <p class="small mb-0">
                                جميع موظفي خدمة العملاء معينون بالفعل على هذا الكورس، 
                                أو لا يوجد موظفين بصلاحيات خدمة عملاء في النظام.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- حقل البحث (اختياري - للبحث داخل القائمة) -->
                @if($availableAgents->count() > 5)
                    <div class="mb-4">
                        <label class="form-label small text-muted">بحث سريع في القائمة</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   id="agentSearch" 
                                   class="form-control" 
                                   placeholder="اكتب للبحث عن موظف..."
                                   autocomplete="off">
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            اكتب اسم الموظف أو بريده للبحث داخل القائمة المنسدلة
                        </small>
                    </div>
                @endif

                <!-- زر الإرسال -->
                @if($availableAgents->count() > 0)
                    <div class="form-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            يمكن تعيين أكثر من موظف لنفس الكورس
                        </small>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-check me-1"></i>
                            تأكيد التعيين
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- معلومات مساعدة -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-lightbulb me-2 text-warning"></i>
                معلومات هامة
            </h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <h6 class="small fw-bold mb-2">
                            <i class="fas fa-eye me-1 text-primary"></i>
                            ماذا سيحدث بعد التعيين؟
                        </h6>
                        <ul class="small mb-0 text-muted" style="line-height: 1.6;">
                            <li>سيتمكن الموظف من رؤية طلاب هذا الكورس فقط</li>
                            <li>سيظهر الكورس في لوحة تحكم الموظف</li>
                            <li>سيستلم الموظف إشعارات متعلقة بطلاب هذا الكورس</li>
                            <li>يمكن تعيين أكثر من موظف لنفس الكورس</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <h6 class="small fw-bold mb-2">
                            <i class="fas fa-shield-alt me-1 text-success"></i>
                            صلاحيات الموظف المعين
                        </h6>
                        <ul class="small mb-0 text-muted" style="line-height: 1.6;">
                            <li>عرض بيانات الطلاب المسجلين في الكورس</li>
                            <li>متابعة حالة الدفع والأقساط</li>
                            <li>إرسال تذكيرات الدفع</li>
                            <li>تسجيل ملاحظات المتابعة</li>
                            <li>لا يمكنه تعديل بيانات الكورس أو الأسعار</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const agentSelect = document.getElementById('agent_id');
    const agentSearch = document.getElementById('agentSearch');
    const assignForm = document.getElementById('assignForm');

    // ✅ وظيفة البحث داخل القائمة المنسدلة
    if (agentSearch && agentSelect) {
        agentSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const options = agentSelect.querySelectorAll('option');
            
            let visibleCount = 0;
            
            options.forEach(option => {
                // تجاهل الخيار الأول "اختر موظف"
                if (option.value === '') {
                    option.style.display = '';
                    return;
                }
                
                const optionText = option.textContent.toLowerCase();
                
                if (optionText.includes(searchTerm)) {
                    option.style.display = '';
                    visibleCount++;
                } else {
                    option.style.display = 'none';
                }
            });
            
            // إذا لم توجد نتائج، أظهر رسالة
            const existingMsg = document.getElementById('searchNoResults');
            if (visibleCount <= 1 && searchTerm) { // 1 لأن الخيار الأول دائماً ظاهر
                if (!existingMsg) {
                    const msg = document.createElement('small');
                    msg.id = 'searchNoResults';
                    msg.className = 'text-danger d-block mt-1';
                    msg.textContent = '⚠️ لا توجد نتائج مطابقة للبحث';
                    agentSearch.closest('.mb-4')?.appendChild(msg);
                }
            } else if (existingMsg) {
                existingMsg.remove();
            }
        });
    }

    // ✅ تأكيد قبل الإرسال
    if (assignForm) {
        assignForm.addEventListener('submit', function(e) {
            const selectedOption = agentSelect?.options[agentSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const agentName = selectedOption.textContent.split('-')[0].trim();
                const courseName = document.querySelector('.course-header h4')?.textContent;
                
                if (!confirm(`هل أنت متأكد من تعيين الموظف "${agentName}" للكورس "${courseName}"؟`)) {
                    e.preventDefault();
                }
            }
        });
    }

    // ✅ تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'top',
            trigger: 'hover'
        });
    });

    // ✅ تحسين تجربة المستخدم: التركيز التلقائي على القائمة
    if (agentSelect && agentSelect.options.length > 1) {
        agentSelect.focus();
    }
});
</script>
@endsection