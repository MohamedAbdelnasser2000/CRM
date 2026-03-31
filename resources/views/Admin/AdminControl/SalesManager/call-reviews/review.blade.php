@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.call-reviews.index') }}">{{ __('Call Reviews') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Review Call') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="fas fa-headset me-1"></i> {{ __('Review Call with :name', ['name' => $callRecord->lead->full_name]) }}
                </h4>
                <div class="d-flex gap-2">
                    @if($callRecord->review)
                        <a href="{{ route('sales.manager.call-reviews.show', $callRecord->review) }}" 
                           class="btn btn-info btn-sm" 
                           title="{{ __('View Existing Review') }}">
                            <i class="fas fa-eye me-1"></i> {{ __('View Review') }}
                        </a>
                    @endif
                    <a href="{{ route('sales.manager.call-reviews.index') }}" 
                       class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('Back to Reviews') }}
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Call Details & Agent Performance -->
                    <div class="col-lg-4">
                        <!-- Call Details Card -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-info-circle me-1"></i> {{ __('Call Details') }}
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <p><strong>{{ __('Agent:') }}</strong></p>
                                    <div class="d-flex align-items-center">
                                        @if($callRecord->agent->avatar)
                                            <img src="{{ asset($callRecord->agent->avatar) }}" width="40" height="40" class="rounded-circle me-2 border">
                                        @else
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center border" style="width:40px;height:40px;">
                                                <span class="fw-bold">{{ substr($callRecord->agent->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="mb-0 fw-bold text-primary">{{ $callRecord->agent->name }}</p>
                                            <small class="text-muted">{{ $callRecord->agent->position ?? __('Sales Agent') }}</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <p><strong>{{ __('Lead Information:') }}</strong></p>
                                    <p class="mb-1"><i class="fas fa-user me-1"></i> {{ $callRecord->lead->full_name }}</p>
                                    <p class="mb-1"><i class="fas fa-envelope me-1"></i> {{ $callRecord->lead->email ?? __('N/A') }}</p>
                                    <p class="mb-1"><i class="fas fa-phone me-1"></i> {{ $callRecord->lead->phone ?? __('N/A') }}</p>
                                    <span class="badge bg-info">{{ ucfirst($callRecord->lead->status) }}</span>
                                </div>
                                
                                <div class="mb-3">
                                    <p><strong>{{ __('Call Information:') }}</strong></p>
                                    <p class="mb-1"><i class="fas fa-calendar-alt me-1"></i> {{ $callRecord->created_at->format('M d, Y') }}</p>
                                    <p class="mb-1"><i class="fas fa-clock me-1"></i> {{ $callRecord->created_at->format('g:i A') }}</p>
                                    <p class="mb-1">
                                        <i class="fas fa-stopwatch me-1"></i>
                                        @if($callRecord->duration_seconds)
                                            {{ floor($callRecord->duration_seconds / 60) }}m {{ $callRecord->duration_seconds % 60 }}s
                                        @else
                                            {{ __('Not recorded') }}
                                        @endif
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-redo me-1"></i> {{ $callRecord->attempts }} {{ __('Attempt(s)') }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-directions me-1"></i>
                                        {{ $callRecord->call_direction === 'outbound' ? __('Outbound') : __('Inbound') }}
                                    </p>
                                </div>
                                
                                <div class="mb-3">
                                    <p><strong>{{ __('Outcome:') }}</strong></p>
                                    {!! $callRecord->outcome_badge !!}
                                    @if($callRecord->follow_up_required)
                                        <br>
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i> {{ __('Follow-up Required') }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Agent Performance Card -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-chart-line me-1"></i> {{ __('Agent Performance') }}
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="progress" style="height: 30px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ ($agentStats['avg_score'] / 5) * 100 }}%" 
                                             aria-valuenow="{{ $agentStats['avg_score'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="5">
                                            {{ $agentStats['avg_score'] }} / 5
                                        </div>
                                    </div>
                                    <small class="text-muted mt-1">{{ __('Average Quality Score') }}</small>
                                </div>
                                
                                <div class="row text-center">
                                    <div class="col-6 border-end">
                                        <h6 class="mb-0">{{ $agentStats['total_reviews'] }}</h6>
                                        <small class="text-muted">{{ __('Reviews') }}</small>
                                    </div>
                                    <div class="col-6">
                                        <h6 class="mb-0">{{ $agentStats['completed_calls'] }}</h6>
                                        <small class="text-muted">{{ __('Calls') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Agent Notes Card -->
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-sticky-note me-1"></i> {{ __('Agent Notes') }}
                            </div>
                            <div class="card-body">
                                @if($callRecord->notes)
                                    <div class="alert alert-light p-3">
                                        {{ $callRecord->notes }}
                                    </div>
                                @else
                                    <p class="text-muted text-center py-3">
                                        <i class="fas fa-info-circle me-1"></i> {{ __('No notes provided.') }}
                                    </p>
                                @endif
                                
                                @if($callRecord->key_points)
                                    <div class="mt-3">
                                        <strong><i class="fas fa-bullseye me-1"></i> {{ __('Key Points:') }}</strong>
                                        <p class="text-muted mt-2">{{ $callRecord->key_points }}</p>
                                    </div>
                                @endif
                                
                                @if($callRecord->next_call_date)
                                    <div class="mt-3">
                                        <strong><i class="fas fa-calendar-check me-1"></i> {{ __('Next Call:') }}</strong>
                                        <p class="text-primary mt-2">{{ $callRecord->next_call_date->format('M d, Y H:i') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Recording, Script & Review Form -->
                    <div class="col-lg-8">
                        <!-- Call Recording Card -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-volume-up me-1"></i> {{ __('Call Recording') }}
                            </div>
                            <div class="card-body">
                                @if($callRecord->recording_url)
                                    <audio controls class="w-100" style="height: 50px;">
                                        <source src="{{ asset($callRecord->recording_url) }}" type="audio/mpeg">
                                        {{ __('Your browser does not support the audio element.') }}
                                    </audio>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-audio text-muted fa-3x mb-2"></i>
                                        <p class="text-muted">{{ __('No recording available.') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Used Script Card -->
                        @if($callRecord->script)
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-file-alt me-1"></i> {{ __('Script Used: :title', ['title' => $callRecord->script->title_ar ?? $callRecord->script->title_en]) }}
                                </div>
                                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                    @foreach($callRecord->script->blocks->sortBy('order') as $block)
                                        <div class="mb-3 p-3 border rounded bg-light">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="text-primary mb-0">{{ $block->title_ar ?? $block->title_en }}</h6>
                                                <span class="badge bg-info">{{ $block->block_type }}</span>
                                            </div>
                                            <p class="mb-0 text-muted">{{ $block->content_ar ?? $block->content_en }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Review Form -->
                        <form method="POST" action="{{ route('sales.manager.call-reviews.store', $callRecord) }}" class="mt-3">
                            @csrf
                            
                            <!-- Quality Score -->
                            <div class="card mb-3">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-star me-1"></i> {{ __('Call Review') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                {{ __('Quality Score') }} <span class="text-danger">*</span>
                                            </label>
                                            <div class="d-flex align-items-center">
                                                <input type="range" class="form-range" name="quality_score" min="0" max="5" step="0.1" value="3" id="qualityRange">
                                                <span class="ms-2 fw-bold text-primary" id="qualityValue">3.0</span>/5
                                            </div>
                                            <small class="form-text text-muted">
                                                {{ __('Rate the agent\'s performance (0-5)') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Feedback -->
                            <div class="card mb-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-comment me-1"></i> {{ __('Feedback') }} <span class="text-danger">*</span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <textarea class="form-control" name="feedback" rows="4"
                                              placeholder="{{ __('Provide detailed feedback on the call...') }}" required>{{ old('feedback') }}</textarea>
                                </div>
                            </div>
                            
                            <!-- Recommendations -->
                            <div class="card mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">
                                        <i class="fas fa-lightbulb me-1"></i> {{ __('Recommendations for Next Call') }} <span class="text-danger">*</span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <textarea class="form-control" name="recommendations" rows="4"
                                              placeholder="{{ __('What should the agent do differently in the next call?') }}" required>{{ old('recommendations') }}</textarea>
                                </div>
                            </div>
                            
                            <!-- ============ SCRIPT ASSIGNMENT SECTION (داخل الفورم) ============ -->
                            <div class="card mb-3 border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-file-signature me-1"></i> {{ __('Assign Script for Next Call') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($callRecord->lead->preferred_instance_id)
                                        <!-- Current Assigned Script -->
                                        @if($currentAssignedScript)
                                            <div class="alert alert-info mb-3">
                                                <h6 class="alert-heading mb-2">
                                                    <i class="fas fa-info-circle me-1"></i> {{ __('Current Assigned Script:') }}
                                                </h6>
                                                <p class="mb-1 fw-bold text-primary">
                                                    {{ $currentAssignedScript->script->title_ar ?? $currentAssignedScript->script->title_en }}
                                                </p>
                                                @if($currentAssignedScript->assignment_notes)
                                                    <small class="text-muted">
                                                        <i class="fas fa-sticky-note me-1"></i>
                                                        {{ $currentAssignedScript->assignment_notes }}
                                                    </small>
                                                @endif
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user-clock me-1"></i>
                                                        {{ __('Assigned by:') }} {{ $currentAssignedScript->assignedBy?->name ?? __('System') }} |
                                                        <i class="fas fa-calendar-alt me-1"></i>
                                                        {{ $currentAssignedScript->assigned_at->format('M d, Y') }}
                                                    </small>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Script Selection -->
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-list me-1"></i> {{ __('Select Script for Next Call') }}
                                            </label>
                                            <select name="next_script_id" class="form-select form-select-lg" id="next_script_id">
                                                <option value="">{{ __('-- Select a script --') }}</option>
                                                @foreach($availableScripts as $script)
                                                    <option value="{{ $script->id }}"
                                                            data-description="{{ $script->description_ar ?? $script->description_en }}"
                                                            {{ old('next_script_id') == $script->id ? 'selected' : '' }}>
                                                        {{ $script->title_ar ?? $script->title_en }}
                                                        @if($script->courseInstances->count() > 0)
                                                            <small class="text-muted">({{ __('Course Specific') }})</small>
                                                        @else
                                                            <small class="text-muted">({{ __('General') }})</small>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted mt-1">
                                                {{ __('Choose the script you want the agent to use in the next call with this lead.') }}
                                            </small>
                                        </div>

                                        <!-- Script Description Preview -->
                                        <div id="script_description_preview" class="alert alert-light d-none mb-3">
                                            <h6 class="alert-heading mb-2">
                                                <i class="fas fa-file-alt me-1"></i> {{ __('Script Description:') }}
                                            </h6>
                                            <p id="script_description_text" class="mb-0 text-muted"></p>
                                        </div>

                                        <!-- Script Notes -->
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="fas fa-sticky-note me-1"></i> {{ __('Notes for the Agent (Optional)') }}
                                            </label>
                                            <textarea name="next_script_notes" class="form-control" rows="3"
                                                      placeholder="{{ __('Write any additional instructions or notes for the agent about using this script...') }}">{{ old('next_script_notes') }}</textarea>
                                            <small class="form-text text-muted mt-1">
                                                {{ __('These notes will be sent to the agent along with the script assignment notification.') }}
                                            </small>
                                        </div>

                                        <!-- Script History -->
                                        @if($scriptHistory->count() > 0)
                                            <div class="mt-4 pt-3 border-top">
                                                <h6 class="mb-3">
                                                    <i class="fas fa-history me-1"></i> {{ __('Script History with this Lead:') }}
                                                </h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>{{ __('Script') }}</th>
                                                                <th>{{ __('Status') }}</th>
                                                                <th>{{ __('Outcome') }}</th>
                                                                <th>{{ __('Date') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($scriptHistory as $history)
                                                                <tr>
                                                                    <td>
                                                                        <strong>{{ $history->script->title_ar ?? $history->script->title_en }}</strong>
                                                                        @if($history->assignment_notes)
                                                                            <br><small class="text-muted">{{ Str::limit($history->assignment_notes, 50) }}</small>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($history->status === 'used')
                                                                            <span class="badge bg-success">{{ __('Used') }}</span>
                                                                        @elseif($history->status === 'assigned')
                                                                            <span class="badge bg-primary">{{ __('Assigned') }}</span>
                                                                        @elseif($history->status === 'overridden')
                                                                            <span class="badge bg-secondary">{{ __('Overridden') }}</span>
                                                                        @elseif($history->status === 'skipped')
                                                                            <span class="badge bg-warning">{{ __('Skipped') }}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($history->callRecord)
                                                                            {!! $history->callRecord->outcome_badge !!}
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $history->assigned_at->format('M d, Y') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            {{ __('This lead is not enrolled in any course instance. Cannot assign scripts.') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <!-- ============ END SCRIPT ASSIGNMENT SECTION ============ -->

                            <!-- Detailed Metrics (Optional) -->
                            <div class="card mb-3">
                                <div class="card-header bg-secondary text-white cursor-pointer" data-bs-toggle="collapse" data-bs-target="#metricsCollapse">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-bar me-1"></i> {{ __('Detailed Metrics (Optional)') }}
                                    </h6>
                                </div>
                                <div class="collapse" id="metricsCollapse">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Greeting') }}</label>
                                                    <select name="greeting_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="greeting_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on greeting...') }}" rows="2">{{ old('greeting_feedback') }}</textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Product Knowledge') }}</label>
                                                    <select name="product_knowledge_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="product_knowledge_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on product knowledge...') }}" rows="2">{{ old('product_knowledge_feedback') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Communication') }}</label>
                                                    <select name="communication_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="communication_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on communication...') }}" rows="2">{{ old('communication_feedback') }}</textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Objection Handling') }}</label>
                                                    <select name="objection_handling_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="objection_handling_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on objection handling...') }}" rows="2">{{ old('objection_handling_feedback') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Closing') }}</label>
                                                    <select name="closing_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="closing_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on closing...') }}" rows="2">{{ old('closing_feedback') }}</textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>{{ __('Professionalism') }}</label>
                                                    <select name="professionalism_score" class="form-select">
                                                        <option value="">{{ __('-- Select --') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} / 5</option>
                                                        @endfor
                                                    </select>
                                                    <textarea name="professionalism_feedback" class="form-control mt-2" 
                                                              placeholder="{{ __('Feedback on professionalism...') }}" rows="2">{{ old('professionalism_feedback') }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('sales.manager.call-reviews.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> {{ __('Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-check-circle me-2"></i> {{ __('Submit Review & Assign Script') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Quality score slider
const qualityRange = document.getElementById('qualityRange');
const qualityValue = document.getElementById('qualityValue');

qualityRange.addEventListener('input', function() {
    qualityValue.textContent = parseFloat(this.value).toFixed(1);
});

// Preview script description when selected
document.getElementById('next_script_id').addEventListener('change', function() {
    const scriptId = this.value;
    
    if (!scriptId) {
        document.getElementById('script_description_preview').classList.add('d-none');
        return;
    }
    
    // Show description
    const selectedOption = this.options[this.selectedIndex];
    const description = selectedOption.getAttribute('data-description');
    
    if (description && description.trim() !== '') {
        document.getElementById('script_description_text').textContent = description;
        document.getElementById('script_description_preview').classList.remove('d-none');
    } else {
        document.getElementById('script_description_preview').classList.add('d-none');
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const scriptSelect = document.getElementById('next_script_id');
    if (scriptSelect.value) {
        // Trigger change event to show description
        const event = new Event('change');
        scriptSelect.dispatchEvent(event);
    }
});
</script>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    border-radius: 0.5rem;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}

.form-range {
    cursor: pointer;
}

.accordion-button {
    font-weight: 500;
}

.accordion-item {
    border-radius: 0.375rem !important;
    overflow: hidden;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.cursor-pointer {
    cursor: pointer;
}
</style>
@endpush