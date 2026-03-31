@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.call-scripts.index') }}">{{ __('Call Scripts') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Create New Script') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-1"></i> {{ __('Create New Call Script') }}
                </h4>
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <h5><i class="fas fa-exclamation-triangle me-1"></i> {{ __('Validation Errors') }}</h5>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('sales.manager.call-scripts.store') }}" method="POST" id="scriptForm">
                    @csrf
                    {{-- حقل مخفي لضمان معالجة الكتل كمصفوفة --}}
                    <input type="hidden" name="blocks_present" value="1">
                    
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-info-circle me-1"></i> {{ __('Basic Information') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Title (Arabic)') }}</label>
                                    <input type="text" name="title_ar" class="form-control @error('title_ar') is-invalid @enderror" 
                                           value="{{ old('title_ar') }}" required>
                                    @error('title_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Title (English)') }}</label>
                                    <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" 
                                           value="{{ old('title_en') }}" required>
                                    @error('title_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (Arabic)') }}</label>
                                    <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" 
                                              rows="3">{{ old('description_ar') }}</textarea>
                                    @error('description_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (English)') }}</label>
                                    <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" 
                                              rows="3">{{ old('description_en') }}</textarea>
                                    @error('description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Course Instances -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <i class="fas fa-book me-1"></i> {{ __('Course Instances') }}
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Select Course Instances') }}</label>
                                <select name="course_instance_ids[]" class="form-select select2-multiple" multiple required>
                                    @foreach($courseInstances as $instance)
                                        <option value="{{ $instance->id }}" 
                                            {{ in_array($instance->id, old('course_instance_ids', [])) ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? ($instance->course->title_ar ?? 'N/A') : ($instance->course->title_en ?? 'N/A') }} 
                                            @if($instance->title)
                                                - {{ $instance->title }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_instance_ids')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ __('This script will be available for all selected course instances.') }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Script Blocks -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-cubes me-1"></i> {{ __('Script Blocks') }}</span>
                            <button type="button" class="btn btn-sm btn-primary" id="addBlock">
                                <i class="fas fa-plus me-1"></i> {{ __('Add Block') }}
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="blocksContainer">
                                {{-- سيتم إضافة الكتل ديناميكيًا هنا --}}
                            </div>
                            
                            @error('blocks')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @else
                                @error('blocks.*.title_ar')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                                @error('blocks.*.content_ar')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Template Import -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-file-import me-1"></i> {{ __('Import from Template') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <select id="templateSelect" class="form-select">
                                        <option value="">{{ __('Select a template...') }}</option>
                                        @foreach($templates as $template)
                                            <option value="{{ $template->id }}">{{ app()->getLocale() == 'ar' ? $template->name_ar : $template->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-info" id="importTemplate">
                                        <i class="fas fa-download me-1"></i> {{ __('Import Template') }}
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-light mt-3" id="templatePreview" style="display:none;">
                                <strong>{{ __('Template Preview:') }}</strong>
                                <div id="templateContent"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('sales.manager.call-scripts.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> <span id="submitText">{{ __('Create Script') }}</span>
                            <span id="spinner" class="spinner-border spinner-border-sm ms-2" role="status" style="display:none;"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let blockCount = 0;

// دالة لإضافة كتلة جديدة
function addBlock(blockData = null) {
    const container = document.getElementById('blocksContainer');
    const index = blockCount;
    
    const blockHtml = `
        <div class="card mb-3 block-item" data-index="${index}">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <span>{{ __('Block') }} ${index + 1}</span>
                <button type="button" class="btn btn-sm btn-danger remove-block">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="card-body">
                <input type="hidden" name="blocks[${index}][id]" value="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">{{ __('Title (Arabic)') }}</label>
                        <input type="text" name="blocks[${index}][title_ar]" class="form-control" 
                               value="${blockData ? blockData.title_ar || '' : ''}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">{{ __('Title (English)') }}</label>
                        <input type="text" name="blocks[${index}][title_en]" class="form-control" 
                               value="${blockData ? blockData.title_en || '' : ''}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">{{ __('Content (Arabic)') }}</label>
                        <textarea name="blocks[${index}][content_ar]" class="form-control" rows="3" required>${blockData ? blockData.content_ar || '' : ''}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">{{ __('Content (English)') }}</label>
                        <textarea name="blocks[${index}][content_en]" class="form-control" rows="3" required>${blockData ? blockData.content_en || '' : ''}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Block Type') }}</label>
                        <select name="blocks[${index}][block_type]" class="form-select">
                            <option value="custom" ${blockData && blockData.block_type === 'custom' ? 'selected' : ''}>{{ __('Custom') }}</option>
                            <option value="introduction" ${blockData && blockData.block_type === 'introduction' ? 'selected' : ''}>{{ __('Introduction') }}</option>
                            <option value="objection" ${blockData && blockData.block_type === 'objection' ? 'selected' : ''}>{{ __('Objection Handling') }}</option>
                            <option value="closing" ${blockData && blockData.block_type === 'closing' ? 'selected' : ''}>{{ __('Closing') }}</option>
                            <option value="screening" ${blockData && blockData.block_type === 'screening' ? 'selected' : ''}>{{ __('Screening') }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', blockHtml);
    blockCount++;
    
    // إضافة وظيفة الحذف
    document.querySelector(`.block-item[data-index="${index}"] .remove-block`).addEventListener('click', function() {
        this.closest('.block-item').remove();
        
        // إعادة ترقيم الكتل المتبقية
        document.querySelectorAll('.block-item').forEach((block, newIndex) => {
            block.setAttribute('data-index', newIndex);
            block.querySelector('.card-header span').textContent = '{{ __("Block") }} ' + (newIndex + 1);
            
            // تحديث أسماء الحقول
            block.querySelectorAll('[name]').forEach(input => {
                const oldName = input.getAttribute('name');
                const newName = oldName.replace(/\[\d+\]/, `[${newIndex}]`);
                input.setAttribute('name', newName);
            });
        });
        
        blockCount = document.querySelectorAll('.block-item').length;
    });
}

// إضافة كتلة عند النقر على الزر
document.getElementById('addBlock').addEventListener('click', function() {
    addBlock();
});

// تهيئة كتلة افتراضية واحدة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    addBlock();
    
    // معالجة استيراد القالب
    document.getElementById('importTemplate').addEventListener('click', function() {
        const templateId = document.getElementById('templateSelect').value;
        if (!templateId) {
            alert('{{ __("Please select a template first.") }}');
            return;
        }
        
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const spinner = document.getElementById('spinner');
        
        submitBtn.disabled = true;
        submitText.textContent = '{{ __("Importing...") }}';
        spinner.style.display = 'inline-block';
        
        fetch(`/admin/sales-manager/call-scripts/import-template`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ template_id: templateId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // مسح الكتل الحالية
                document.getElementById('blocksContainer').innerHTML = '';
                blockCount = 0;
                
                // إضافة الكتل من القالب
                if (data.blocks_template && Array.isArray(data.blocks_template)) {
                    data.blocks_template.forEach(block => {
                        addBlock(block);
                    });
                }
                
                // عرض المعاينة
                document.getElementById('templatePreview').style.display = 'block';
                document.getElementById('templateContent').innerHTML = `
                    <p><strong>${data.template.name_ar || data.template.name_en}</strong></p>
                    <p>${data.template.description_ar || data.template.description_en || ''}</p>
                    <p><small class="text-muted">{{ __('Blocks imported:') }} ${data.blocks_template?.length || 0}</small></p>
                `;
                
                alert('{{ __("Template imported successfully!") }}');
            } else {
                alert(data.error || '{{ __("Failed to import template.") }}');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("An error occurred while importing the template.") }}');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitText.textContent = '{{ __("Create Script") }}';
            spinner.style.display = 'none';
        });
    });
    
    // منع إعادة الإرسال المتعددة
    document.getElementById('scriptForm').addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const spinner = document.getElementById('spinner');
        
        submitBtn.disabled = true;
        submitText.textContent = '{{ __("Saving...") }}';
        spinner.style.display = 'inline-block';
    });
});
</script>
@endpush