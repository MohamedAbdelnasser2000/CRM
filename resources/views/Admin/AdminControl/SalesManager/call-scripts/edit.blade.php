@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}" class="text-decoration-none">
            <i class="fas fa-home me-1"></i>{{ __('Sales Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.call-scripts.index') }}" class="text-decoration-none">
            {{ __('Call Scripts') }}
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-edit me-1"></i>{{ __('Edit Script') }}
    </li>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h4 class="card-title mb-0 fw-bold">
                        <i class="fas fa-edit text-warning me-2"></i> {{ __('Edit Call Script') }}
                    </h4>
                    <a href="{{ route('sales.manager.call-scripts.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('Back to List') }}
                    </a>
                </div>

                <div class="card-body">
                    <!-- ✅ الفورم مصحح: تمرير $call_script->id مباشرة -->
                    <form action="{{ route('sales.manager.call-scripts.update', $call_script->id) }}"
                        method="POST"
                        id="editScriptForm">
                        @csrf
                        @method('PUT')

                        <!-- Script Information Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-info-circle me-2"></i>{{ __('Script Information') }}
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="title_ar" class="form-label fw-bold">
                                            <i class="fas fa-heading me-1"></i>{{ __('Title (Arabic)') }} <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control @error('title_ar') is-invalid @enderror"
                                               id="title_ar"
                                               name="title_ar"
                                               value="{{ old('title_ar', $call_script->title_ar) }}"
                                               placeholder="{{ __('Enter script title in Arabic') }}"
                                               required>
                                        @error('title_ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="title_en" class="form-label fw-bold">
                                            <i class="fas fa-heading me-1"></i>{{ __('Title (English)') }} <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control @error('title_en') is-invalid @enderror"
                                               id="title_en"
                                               name="title_en"
                                               value="{{ old('title_en', $call_script->title_en) }}"
                                               placeholder="{{ __('Enter script title in English') }}"
                                               required>
                                        @error('title_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="description_ar" class="form-label fw-bold">
                                            <i class="fas fa-align-left me-1"></i>{{ __('Description (Arabic)') }}
                                        </label>
                                        <textarea class="form-control @error('description_ar') is-invalid @enderror"
                                                  id="description_ar"
                                                  name="description_ar"
                                                  rows="3"
                                                  placeholder="{{ __('Enter script description in Arabic') }}">{{ old('description_ar', $call_script->description_ar) }}</textarea>
                                        @error('description_ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="description_en" class="form-label fw-bold">
                                            <i class="fas fa-align-left me-1"></i>{{ __('Description (English)') }}
                                        </label>
                                        <textarea class="form-control @error('description_en') is-invalid @enderror"
                                                  id="description_en"
                                                  name="description_en"
                                                  rows="3"
                                                  placeholder="{{ __('Enter script description in English') }}">{{ old('description_en', $call_script->description_en) }}</textarea>
                                        @error('description_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Course Instances Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-book me-2"></i>{{ __('Course Instances') }}
                                </span>
                                <span class="badge bg-light text-dark">
                                    {{ __('Select at least one course instance') }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-check-square me-1"></i>{{ __('Select Course Instances') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="row g-2">
                                            @forelse($courseInstances as $instance)
                                                <div class="col-md-4">
                                                    <div class="form-check border rounded p-3 h-100 bg-light-hover">
                                                        <input class="form-check-input"
                                                               type="checkbox"
                                                               name="course_instance_ids[]"
                                                               value="{{ $instance->id }}"
                                                               id="instance_{{ $instance->id }}"
                                                               {{ in_array($instance->id, $linkedInstanceIds) ? 'checked' : '' }}>
                                                        <label class="form-check-label w-100" for="instance_{{ $instance->id }}">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <strong class="d-block">
                                                                        {{ app()->getLocale() == 'ar' ? $instance->course->title_ar : $instance->course->title_en }}
                                                                    </strong>
                                                                    <small class="text-muted d-block mt-1">
                                                                        <i class="fas fa-calendar me-1"></i>
                                                                        {{ $instance->start_date?->format('M d, Y') }} - {{ $instance->end_date?->format('M d, Y') }}
                                                                    </small>
                                                                    <small class="text-muted d-block">
                                                                        <i class="fas fa-users me-1"></i>
                                                                        {{ $instance->capacity }} {{ __('seats') }}
                                                                    </small>
                                                                </div>
                                                                @if(in_array($instance->id, $linkedInstanceIds))
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-check"></i> {{ __('Linked') }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-12 text-center py-4">
                                                    <i class="fas fa-inbox fa-3x text-muted mb-2"></i>
                                                    <p class="text-muted">{{ __('No active course instances available') }}</p>
                                                </div>
                                            @endforelse
                                        </div>
                                        @error('course_instance_ids')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Script Blocks Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-cubes me-2"></i>{{ __('Script Blocks') }}
                                </span>
                                <button type="button" class="btn btn-sm btn-light" id="addBlockBtn">
                                    <i class="fas fa-plus me-1"></i>{{ __('Add Block') }}
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="blocksContainer">
                                    @forelse($call_script->blocks as $index => $block)
                                        <div class="block-item mb-3 p-3 border rounded bg-light" data-block-id="{{ $block->id }}">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-cube me-2"></i>{{ __('Block') }} {{ $index + 1 }}
                                                </h6>
                                                <button type="button" class="btn btn-sm btn-danger remove-block">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <input type="hidden" name="blocks[{{ $index }}][id]" value="{{ $block->id }}">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-heading me-1"></i>{{ __('Title (Arabic)') }} <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                           class="form-control @error('blocks.' . $index . '.title_ar') is-invalid @enderror"
                                                           name="blocks[{{ $index }}][title_ar]"
                                                           value="{{ old('blocks.' . $index . '.title_ar', $block->title_ar) }}"
                                                           placeholder="{{ __('Enter block title in Arabic') }}"
                                                           required>
                                                    @error('blocks.' . $index . '.title_ar')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-heading me-1"></i>{{ __('Title (English)') }} <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                           class="form-control @error('blocks.' . $index . '.title_en') is-invalid @enderror"
                                                           name="blocks[{{ $index }}][title_en]"
                                                           value="{{ old('blocks.' . $index . '.title_en', $block->title_en) }}"
                                                           placeholder="{{ __('Enter block title in English') }}"
                                                           required>
                                                    @error('blocks.' . $index . '.title_en')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-align-left me-1"></i>{{ __('Content (Arabic)') }} <span class="text-danger">*</span>
                                                    </label>
                                                    <textarea class="form-control @error('blocks.' . $index . '.content_ar') is-invalid @enderror"
                                                              name="blocks[{{ $index }}][content_ar]"
                                                              rows="4"
                                                              placeholder="{{ __('Enter block content in Arabic') }}"
                                                              required>{{ old('blocks.' . $index . '.content_ar', $block->content_ar) }}</textarea>
                                                    @error('blocks.' . $index . '.content_ar')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-align-left me-1"></i>{{ __('Content (English)') }} <span class="text-danger">*</span>
                                                    </label>
                                                    <textarea class="form-control @error('blocks.' . $index . '.content_en') is-invalid @enderror"
                                                              name="blocks[{{ $index }}][content_en]"
                                                              rows="4"
                                                              placeholder="{{ __('Enter block content in English') }}"
                                                              required>{{ old('blocks.' . $index . '.content_en', $block->content_en) }}</textarea>
                                                    @error('blocks.' . $index . '.content_en')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-tag me-1"></i>{{ __('Block Type') }}
                                                    </label>
                                                    <select class="form-select @error('blocks.' . $index . '.block_type') is-invalid @enderror"
                                                            name="blocks[{{ $index }}][block_type]">
                                                        <option value="custom" {{ $block->block_type == 'custom' ? 'selected' : '' }}>
                                                            {{ __('Custom') }}
                                                        </option>
                                                        <option value="introduction" {{ $block->block_type == 'introduction' ? 'selected' : '' }}>
                                                            {{ __('Introduction') }}
                                                        </option>
                                                        <option value="objection" {{ $block->block_type == 'objection' ? 'selected' : '' }}>
                                                            {{ __('Objection Handling') }}
                                                        </option>
                                                        <option value="closing" {{ $block->block_type == 'closing' ? 'selected' : '' }}>
                                                            {{ __('Closing') }}
                                                        </option>
                                                        <option value="screening" {{ $block->block_type == 'screening' ? 'selected' : '' }}>
                                                            {{ __('Screening') }}
                                                        </option>
                                                    </select>
                                                    @error('blocks.' . $index . '.block_type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">
                                                        <i class="fas fa-sort me-1"></i>{{ __('Order') }}
                                                    </label>
                                                    <input type="number"
                                                           class="form-control @error('blocks.' . $index . '.order') is-invalid @enderror"
                                                           name="blocks[{{ $index }}][order]"
                                                           value="{{ old('blocks.' . $index . '.order', $index) }}"
                                                           min="0">
                                                    @error('blocks.' . $index . '.order')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-2"></i>
                                            <p class="text-muted">{{ __('No blocks added yet. Click "Add Block" to start.') }}</p>
                                        </div>
                                    @endforelse
                                </div>
                                @error('blocks')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Template Import Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-magic me-2"></i>{{ __('Import from Template') }}
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label for="template_id" class="form-label fw-bold">
                                            <i class="fas fa-file-import me-1"></i>{{ __('Select Template') }}
                                        </label>
                                        <select class="form-select" id="template_id">
                                            <option value="">{{ __('-- Select a template --') }}</option>
                                            @foreach($templates as $template)
                                                <option value="{{ $template->id }}">
                                                    {{ app()->getLocale() == 'ar' ? $template->name_ar : $template->name_en }}
                                                    ({{ $template->category }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="button" class="btn btn-warning w-100" id="importTemplateBtn">
                                            <i class="fas fa-download me-1"></i>{{ __('Import Template') }}
                                        </button>
                                    </div>
                                </div>
                                <div class="alert alert-info mt-3 d-none" id="templatePreview">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-1"></i>{{ __('Template Preview') }}
                                    </h6>
                                    <div id="templateContent"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('sales.manager.call-scripts.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>{{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>{{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-light-hover:hover {
        background-color: #f8f9fa !important;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .block-item {
        transition: all 0.3s ease;
    }
    
    .block-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .form-check-input:checked + .form-check-label {
        background-color: #e8f5e9;
        border-color: #28a745;
    }
    
    .alert-info {
        background-color: #e7f3ff;
        border-color: #b3d7ff;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const blocksContainer = document.getElementById('blocksContainer');
    let blockCounter = {{ $call_script->blocks->count() }};

    // Add Block Button
    document.getElementById('addBlockBtn').addEventListener('click', function() {
        const blockHtml = `
            <div class="block-item mb-3 p-3 border rounded bg-light" data-block-id="new_${blockCounter}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">
                        <i class="fas fa-cube me-2"></i>{{ __('Block') }} ${blockCounter + 1}
                    </h6>
                    <button type="button" class="btn btn-sm btn-danger remove-block">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                
                <input type="hidden" name="blocks[${blockCounter}][id]" value="">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-heading me-1"></i>{{ __('Title (Arabic)') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="blocks[${blockCounter}][title_ar]" 
                               placeholder="{{ __('Enter block title in Arabic') }}" 
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-heading me-1"></i>{{ __('Title (English)') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="blocks[${blockCounter}][title_en]" 
                               placeholder="{{ __('Enter block title in English') }}" 
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-align-left me-1"></i>{{ __('Content (Arabic)') }} <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  name="blocks[${blockCounter}][content_ar]" 
                                  rows="4" 
                                  placeholder="{{ __('Enter block content in Arabic') }}" 
                                  required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-align-left me-1"></i>{{ __('Content (English)') }} <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  name="blocks[${blockCounter}][content_en]" 
                                  rows="4" 
                                  placeholder="{{ __('Enter block content in English') }}" 
                                  required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-tag me-1"></i>{{ __('Block Type') }}
                        </label>
                        <select class="form-select" name="blocks[${blockCounter}][block_type]">
                            <option value="custom">{{ __('Custom') }}</option>
                            <option value="introduction">{{ __('Introduction') }}</option>
                            <option value="objection">{{ __('Objection Handling') }}</option>
                            <option value="closing">{{ __('Closing') }}</option>
                            <option value="screening">{{ __('Screening') }}</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="fas fa-sort me-1"></i>{{ __('Order') }}
                        </label>
                        <input type="number" 
                               class="form-control" 
                               name="blocks[${blockCounter}][order]" 
                               value="${blockCounter}" 
                               min="0">
                    </div>
                </div>
            </div>
        `;
        
        blocksContainer.insertAdjacentHTML('beforeend', blockHtml);
        blockCounter++;
        
        // Re-initialize remove button event
        initializeRemoveButtons();
    });

    // Remove Block Button
    function initializeRemoveButtons() {
        document.querySelectorAll('.remove-block').forEach(button => {
            button.addEventListener('click', function() {
                const blockItem = this.closest('.block-item');
                if (blockItem) {
                    if (confirm('{{ __("Are you sure you want to remove this block?") }}')) {
                        blockItem.remove();
                    }
                }
            });
        });
    }
    
    initializeRemoveButtons();

    // Import Template
    document.getElementById('importTemplateBtn').addEventListener('click', function() {
        const templateId = document.getElementById('template_id').value;
        
        if (!templateId) {
            alert('{{ __("Please select a template first.") }}');
            return;
        }

        if (confirm('{{ __("This will replace all existing blocks. Are you sure?") }}')) {
            fetch(`/en/salesmanagerdashboard/call-scripts/import-from-template`, {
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
                    // Clear existing blocks
                    blocksContainer.innerHTML = '';
                    blockCounter = 0;
                    
                    // Add template blocks
                    if (data.blocks_template) {
                        data.blocks_template.forEach(block => {
                            const blockHtml = `
                                <div class="block-item mb-3 p-3 border rounded bg-light" data-block-id="new_${blockCounter}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0">
                                            <i class="fas fa-cube me-2"></i>{{ __('Block') }} ${blockCounter + 1}
                                        </h6>
                                        <button type="button" class="btn btn-sm btn-danger remove-block">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <input type="hidden" name="blocks[${blockCounter}][id]" value="">
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-heading me-1"></i>{{ __('Title (Arabic)') }} <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="blocks[${blockCounter}][title_ar]" 
                                                   value="${block.title_ar || ''}" 
                                                   placeholder="{{ __('Enter block title in Arabic') }}" 
                                                   required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-heading me-1"></i>{{ __('Title (English)') }} <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="blocks[${blockCounter}][title_en]" 
                                                   value="${block.title_en || ''}" 
                                                   placeholder="{{ __('Enter block title in English') }}" 
                                                   required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-align-left me-1"></i>{{ __('Content (Arabic)') }} <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" 
                                                      name="blocks[${blockCounter}][content_ar]" 
                                                      rows="4" 
                                                      placeholder="{{ __('Enter block content in Arabic') }}" 
                                                      required>${block.content_ar || ''}</textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-align-left me-1"></i>{{ __('Content (English)') }} <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" 
                                                      name="blocks[${blockCounter}][content_en]" 
                                                      rows="4" 
                                                      placeholder="{{ __('Enter block content in English') }}" 
                                                      required>${block.content_en || ''}</textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-tag me-1"></i>{{ __('Block Type') }}
                                            </label>
                                            <select class="form-select" name="blocks[${blockCounter}][block_type]">
                                                <option value="custom" ${block.block_type == 'custom' ? 'selected' : ''}>{{ __('Custom') }}</option>
                                                <option value="introduction" ${block.block_type == 'introduction' ? 'selected' : ''}>{{ __('Introduction') }}</option>
                                                <option value="objection" ${block.block_type == 'objection' ? 'selected' : ''}>{{ __('Objection Handling') }}</option>
                                                <option value="closing" ${block.block_type == 'closing' ? 'selected' : ''}>{{ __('Closing') }}</option>
                                                <option value="screening" ${block.block_type == 'screening' ? 'selected' : ''}>{{ __('Screening') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-sort me-1"></i>{{ __('Order') }}
                                            </label>
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="blocks[${blockCounter}][order]" 
                                                   value="${block.order || blockCounter}" 
                                                   min="0">
                                        </div>
                                    </div>
                                </div>
                            `;
                            
                            blocksContainer.insertAdjacentHTML('beforeend', blockHtml);
                            blockCounter++;
                        });
                        
                        // Re-initialize remove buttons
                        initializeRemoveButtons();
                        
                        showToast('{{ __("Template imported successfully!") }}', 'success');
                    }
                } else {
                    alert(data.error || '{{ __("Failed to import template.") }}');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('{{ __("An error occurred while importing the template.") }}');
            });
        }
    });

    // Template Preview
    document.getElementById('template_id').addEventListener('change', function() {
        const templateId = this.value;
        const templatePreview = document.getElementById('templatePreview');
        const templateContent = document.getElementById('templateContent');
        
        if (templateId) {
            fetch(`/en/salesmanagerdashboard/api/call-scripts/template/${templateId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        templateContent.innerHTML = `
                            <p><strong>{{ __('Name') }}:</strong> ${data.template.name}</p>
                            <p><strong>{{ __('Category') }}:</strong> ${data.template.category}</p>
                            <p><strong>{{ __('Blocks') }}:</strong> ${data.template.blocks_count}</p>
                            <p><strong>{{ __('Description') }}:</strong> ${data.template.description || '—'}</p>
                        `;
                        templatePreview.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        } else {
            templatePreview.classList.add('d-none');
        }
    });

    // Form validation
    document.getElementById('editScriptForm').addEventListener('submit', function(e) {
        const courseInstances = document.querySelectorAll('input[name="course_instance_ids[]"]:checked');
        
        if (courseInstances.length === 0) {
            e.preventDefault();
            alert('{{ __("Please select at least one course instance.") }}');
            return false;
        }
        
        const blocks = document.querySelectorAll('.block-item');
        if (blocks.length === 0) {
            e.preventDefault();
            alert('{{ __("Please add at least one script block.") }}');
            return false;
        }
    });

    // Toast notification function
    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.style.position = 'fixed';
            container.style.top = '20px';
            container.style.left = '50%';
            container.style.transform = 'translateX(-50%)';
            container.style.zIndex = '9999';
            container.style.width = '350px';
            document.body.appendChild(container);
        }
        
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'info')} alert-dismissible fade show`;
        toast.role = 'alert';
        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        toast.style.borderRadius = '8px';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-triangle' : 'info-circle')} fa-2x me-3"></i>
                <div>${message}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.getElementById('toast-container').innerHTML = '';
        document.getElementById('toast-container').appendChild(toast);
        
        setTimeout(() => {
            toast.classList.remove('show');
            toast.classList.add('fade');
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 300);
        }, 3000);
    }
});
// قبل إرسال الفورم، اطبع البيانات
document.getElementById('editScriptForm').addEventListener('submit', function(e) {
    console.log('=== Form Data Debug ===');
    
    const formData = new FormData(this);
    for (let [key, value] of formData.entries()) {
        console.log(key, ':', value);
    }
    
    console.log('=== Blocks Data ===');
    document.querySelectorAll('.block-item').forEach((item, index) => {
        const blockId = item.querySelector('input[name="blocks[' + index + '][id]"]')?.value;
        const titleAr = item.querySelector('input[name="blocks[' + index + '][title_ar]"]')?.value;
        console.log('Block ' + index + ':', { id: blockId, title_ar: titleAr });
    });
});
</script>
@endpush