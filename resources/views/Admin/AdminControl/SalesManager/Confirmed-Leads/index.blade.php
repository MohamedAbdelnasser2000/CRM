@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('SalesManager.ConfirmedLeads') }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-check-circle me-1"></i> {{ __('SalesManager.ConfirmedLeads') }}
            </h4>
            {{-- ✅ زر التحويل الجماعي بدون form حوله --}}
            <button type="button" class="btn btn-success" id="bulkConvertBtn" disabled>
                <i class="fas fa-user-graduate me-1"></i> {{ __('SalesManager.ConvertSelectedToStudents') }}
            </button>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warnings'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>{{ __('Warning') }}:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach(session('warnings') as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stats Summary -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $totalConfirmed }}</h5>
                            <small>{{ __('SalesManager.TotalConfirmedLeads') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $convertedCount }}</h5>
                            <small>{{ __('SalesManager.AlreadyConverted') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $pendingConversion }}</h5>
                            <small>{{ __('SalesManager.PendingConversion') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">{{ __('SalesManager.Search') }}</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('SalesManager.SearchByNameOrPhone') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('SalesManager.Source') }}</label>
                    <select name="source" class="form-select">
                        <option value="">{{ __('SalesManager.AllSources') }}</option>
                        @foreach($leadSources as $source)
                            <option value="{{ $source->id }}" {{ request('source') == $source->id ? 'selected' : '' }}>
                                {{ app()->getLocale() == 'ar' ? $source->name_ar : $source->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('SalesManager.AssignedTo') }}</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">{{ __('SalesManager.AllAgents') }}</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('assigned_to') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> {{ __('SalesManager.Filter') }}
                    </button>
                </div>
            </form>

            {{-- ✅ إزالة الفورم الخارجي من هنا --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th>{{ __('SalesManager.Student') }}</th>
                            <th>{{ __('SalesManager.Program') }}</th>
                            <th>{{ __('SalesManager.Source') }}</th>
                            <th>{{ __('SalesManager.AssignedTo') }}</th>
                            <th>{{ __('SalesManager.CreatedAt') }}</th>
                            <th>{{ __('SalesManager.Status') }}</th>
                            <th>{{ __('SalesManager.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td>
                                    @if(!$lead->student)
                                        <div class="form-check">
                                            <input class="form-check-input lead-checkbox" 
                                                   type="checkbox" 
                                                   name="lead_ids[]" 
                                                   value="{{ $lead->id }}"
                                                   id="lead-{{ $lead->id }}"
                                                   data-lead-name="{{ $lead->full_name }}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $lead->full_name }}</strong><br>
                                    <small class="text-muted">{{ $lead->phone }} | {{ $lead->email }}</small>
                                </td>
                                <td>
                                    @if($lead->preferredCourse)
                                        {{ app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->leadSource)
                                        <span class="badge bg-info">
                                            {{ app()->getLocale() == 'ar' ? $lead->leadSource->name_ar : $lead->leadSource->name_en }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->assignee)
                                        <span class="badge bg-primary">{{ $lead->assignee->name }}</span>
                                    @else
                                        <span class="text-muted">{{ __('Unassigned') }}</span>
                                    @endif
                                </td>
                                <td>{{ $lead->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($lead->student)
                                        <span class="badge bg-success">
                                            <i class="fas fa-user-graduate me-1"></i>{{ __('Converted') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ __('Student ID') }}: {{ $lead->student->id }}</small>
                                    @else
                                        {!! $lead->status !!}
                                    @endif
                                </td>
                                <td>
                                    @if($lead->student)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>{{ __('Converted') }}
                                        </span>
                                    @else
                                        {{-- ✅ فورم التحويل الفردي - الآن سيعمل لأن لا يوجد فورم أب --}}
                                        <form action="{{ route('sales.manager.confirmed-leads.convert', $lead->id) }}" 
                                              method="POST" 
                                              style="display:inline;"
                                              class="convert-form"
                                              data-lead-id="{{ $lead->id }}"
                                              data-lead-name="{{ $lead->full_name }}">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm btn-success convert-btn"
                                                    data-lead-name="{{ $lead->full_name }}"
                                                    data-lead-id="{{ $lead->id }}"
                                                    title="{{ __('SalesManager.ConvertToStudent') }}"
                                                    id="convert-btn-{{ $lead->id }}">
                                                <i class="fas fa-user-graduate"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p class="mb-0">{{ __('SalesManager.NoConfirmedLeadsFound') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ✅ فورم التحويل الجماعي منفصل تماماً في الأسفل --}}
            <form id="bulkConvertForm" method="POST" action="{{ route('sales.manager.confirmed-leads.bulk-convert') }}" style="display: none;">
                @csrf
                <div id="bulkConvertInputs"></div>
            </form>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $leads->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    
    console.log('🔧 Trace Script Loaded - Fixed Nested Forms Issue');
    
    function showTraceMessage(msg, type = 'info') {
        const div = document.createElement('div');
        div.style.cssText = `
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            padding: 10px 20px; border-radius: 5px; color: white;
            background: ${type === 'error' ? '#e74c3c' : type === 'success' ? '#2ecc71' : '#3498db'};
            box-shadow: 0 2px 10px rgba(0,0,0,0.2); font-size: 14px;
        `;
        div.textContent = msg;
        document.body.appendChild(div);
        setTimeout(() => div.remove(), 3000);
    }

    function forceSubmitForm(form) {
        console.log('📤 Force submitting form:', form.action);
        if (typeof form.submit === 'function') {
            form.submit();
        } else {
            const tempBtn = document.createElement('button');
            tempBtn.type = 'submit';
            tempBtn.style.display = 'none';
            form.appendChild(tempBtn);
            tempBtn.click();
            tempBtn.remove();
        }
    }

    // ✅ معالجة التحويل الفردي
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.convert-btn');
        if (!btn) return;
        
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        console.log('🎯 Step 1: Convert button clicked');
        showTraceMessage('🎯 تم النقر على الزر', 'info');
        
        const form = btn.closest('form');
        const leadId = btn.dataset.leadId;
        const leadName = btn.dataset.leadName;
        const actionUrl = form?.action;
        
        console.log('📦 Step 2: Form data:', { leadId, leadName, actionUrl });
        showTraceMessage(`🔗 URL: ${actionUrl}`, 'info');
        
        if (!confirm(`تحويل: ${leadName}\n\nURL: ${actionUrl}\n\nاستمرار؟`)) {
            console.log('❌ Cancelled');
            showTraceMessage('❌ تم الإلغاء', 'error');
            return;
        }
        
        console.log('✅ Step 3: Confirmed, submitting...');
        showTraceMessage('✅ جاري الإرسال...', 'success');
        
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '⏳';
        
        try {
            forceSubmitForm(form);
            console.log('🚀 Request sent');
        } catch (err) {
            console.error('💥 Error:', err);
            showTraceMessage('💥 خطأ: ' + err.message, 'error');
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });
    
    // ✅ معالجة التحويل الجماعي (بدون فورم خارجي)
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.lead-checkbox');
        const bulkConvertBtn = document.getElementById('bulkConvertBtn');
        const bulkForm = document.getElementById('bulkConvertForm');
        const bulkInputs = document.getElementById('bulkConvertInputs');
        
        function updateBulkButton() {
            const checked = Array.from(checkboxes).filter(cb => cb.checked);
            if (bulkConvertBtn) {
                bulkConvertBtn.disabled = checked.length === 0;
                bulkConvertBtn.innerHTML = checked.length > 0 
                    ? `<i class="fas fa-user-graduate me-1"></i> تحويل (${checked.length})`
                    : `<i class="fas fa-user-graduate me-1"></i> {{ __('SalesManager.ConvertSelectedToStudents') }}`;
            }
        }
        
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => { if (!cb.disabled) cb.checked = this.checked; });
                updateBulkButton();
            });
        }
        
        checkboxes.forEach(cb => cb.addEventListener('change', updateBulkButton));
        
        // ✅ عند النقر على زر التحويل الجماعي
        if (bulkConvertBtn) {
            bulkConvertBtn.addEventListener('click', function() {
                const checked = Array.from(checkboxes).filter(cb => cb.checked);
                if (checked.length === 0) return;
                
                const leadNames = checked.map(cb => cb.dataset.leadName).join(', ');
                
                if (!confirm(`تحويل ${checked.length} ليد إلى طلاب؟\n\n${leadNames}`)) return;
                
                // إنشاء inputs مخفية للـ lead_ids
                bulkInputs.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'lead_ids[]';
                    input.value = cb.value;
                    bulkInputs.appendChild(input);
                });
                
                console.log('🚀 Bulk convert submitting to:', bulkForm.action);
                bulkForm.submit();
            });
        }
    });
    
})();
</script>
@endpush