<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CallRecord extends Model
{
    protected $table = 'call_records';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    // ✅ إضافة الخصائص المهمة جداً للـ UUID
    protected $keyType = 'string';      // ← الـ ID هو نص وليس رقم
    public $incrementing = false;       // ← الـ ID لا يتزايد تلقائياً

    protected $fillable = [
        'lead_id',
        'agent_id',
        'script_id',
        'recording_url',
        'duration_seconds',
        'notes',
        'next_call_date',
        'call_direction',
        'attempts',
        'follow_up_required',
        'started_at',
        'ended_at',
        'agent_self_rating',
        'key_points',
        'outcome',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'duration_seconds' => 'integer',
        'attempts' => 'integer',
        'follow_up_required' => 'boolean',
        'agent_self_rating' => 'integer',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'next_call_date' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    // في ملف CallRecord.php

// ✅ تصحيح العلاقة
public function scriptHistory()
{
    return $this->hasOne(LeadScriptHistory::class, 'call_record_id', 'id');
}

// ✅ إضافة دالة لربط المكالمة بالسكريبت المستخدم
public function linkToScriptHistory($scriptId = null)
{
    $lead = $this->lead;
    
    if (!$lead) {
        return null;
    }
    
    // إذا تم تحديد سكريبت، استخدمه
    if ($scriptId) {
        $history = LeadScriptHistory::create([
            'lead_id' => $lead->id,
            'script_id' => $scriptId,
            'used_by_agent' => $this->agent_id,
            'call_record_id' => $this->id,
            'assignment_type' => 'agent_selected',
            'status' => 'used',
            'assigned_at' => now(),
            'used_at' => now(),
        ]);
        
        return $history;
    }
    
    // البحث عن سكريبت مخصص لهذا الليد
    $currentScript = $lead->currentAssignedScript;
    
    if ($currentScript) {
        // تحديث السكريبت الحالي
        $currentScript->update([
            'status' => 'used',
            'used_by_agent' => $this->agent_id,
            'call_record_id' => $this->id,
            'used_at' => now(),
        ]);
        
        return $currentScript;
    }
    
    return null;
}
public function getOutcomeBadgeAttribute()
{
    $badges = [
        'confirmed' => 'bg-success',
        'interested' => 'bg-primary',
        'maybe' => 'bg-warning',
        'rejected' => 'bg-danger',
        'no_answer' => 'bg-secondary',
        'vip' => 'bg-purple',
        'answer' => 'bg-info',
    ];
    return $badges[$this->outcome] ?? 'bg-light';
}
// في ملف CallRecord.php
// في نموذج CallRecord.php

/**
 * علاقة واحدة إلى واحدة مع المراجعة
 */
public function review()
{
    return $this->hasOne(CallReview::class, 'call_record_id', 'id');
}

/**
 * هل المكالمة لديها مراجعة بالفعل؟
 */
public function hasReview()
{
    return $this->review()->exists();
}

// عند إنشاء مكالمة جديدة، سجل استخدام السكريبت
public static function startCallWithScript($leadId, $agentId, $scriptId = null)
{
    $lead = Lead::findOrFail($leadId);
    
    // إذا لم يُحدد سكريبت، خذ السكريبت الحالي المخصص
    $scriptId = $scriptId ?? $lead->next_script_id;
    
    // سجل الاستخدام في التاريخ
    $history = LeadScriptHistory::create([
        'lead_id' => $leadId,
        'script_id' => $scriptId,
        'assigned_by' => $lead->currentAssignedScript?->assigned_by ?? auth()->id(),
        'used_by_agent' => $agentId,
        'assignment_type' => $lead->currentAssignedScript?->assignment_type ?? 'auto_default',
        'status' => 'used',
        'assigned_at' => now(),
        'used_at' => now(),
    ]);
    
    // أنشئ سجل المكالمة
    $callRecord = self::create([
        'lead_id' => $leadId,
        'agent_id' => $agentId,
        'script_id' => $scriptId,
        'call_direction' => 'outbound',
        'status' => 'scheduled',
        'started_at' => now(),
    ]);
    
    // ربط التاريخ بسجل المكالمة
    $history->update(['call_record_id' => $callRecord->id]);
    
    return $callRecord;
}
// في نموذج CallRecord.php 
public static function createForLead($leadId, $agentId, $scriptId = null)
{
    $lead = Lead::findOrFail($leadId);
    
    // إذا لم يُحدد سكريبت، خذ السكريبت الحالي المخصص
    $scriptId = $scriptId ?? $lead->next_script_id;
    
    // إنشاء تسجيل في التاريخ
    $history = LeadScriptHistory::create([
        'lead_id' => $leadId,
        'script_id' => $scriptId,
        'used_by_agent' => $agentId,
        'status' => 'used',
        'used_at' => now(),
    ]);
    
    // إنشاء سجل المكالمة
    $callRecord = self::create([
        'lead_id' => $leadId,
        'agent_id' => $agentId,
        'script_id' => $scriptId,
    ]);
    
    // ربط التاريخ بسجل المكالمة
    $history->update(['call_record_id' => $callRecord->id]);
    
    return $callRecord;
}  
/**
 * الحصول على المراجعة أو رمي خطأ
 */
public function getReviewOrFail()
{
    $review = $this->review;
    
    if (!$review) {
        throw new \Exception('هذه المكالمة ليس لديها مراجعة بعد.');
    }
    
    return $review;
}
public function getOutcomeIconAttribute()
{
    $icons = [
        'confirmed' => 'fa-check-circle',
        'interested' => 'fa-thumbs-up',
        'maybe' => 'fa-question-circle',
        'rejected' => 'fa-times-circle',
        'no_answer' => 'fa-phone-slash',
        'vip' => 'fa-crown',
        'answer' => 'fa-phone',
    ];
    return $icons[$this->outcome] ?? 'fa-question';
}

public function getOutcomeLabelAttribute()
{
    $labels = [
        'confirmed' => __('Confirmed'),
        'interested' => __('Interested'),
        'maybe' => __('Maybe'),
        'rejected' => __('Rejected'),
        'no_answer' => __('No Answer'),
        'vip' => __('VIP'),
        'answer' => __('Answered'),
    ];
    return $labels[$this->outcome] ?? $this->outcome;
}
    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    /**
     * Get the primary key for the model.
     *
     * @return string
     */
    public function getKeyName()
    {
        return 'id';
    }

    /**
     * Set the keys for a save update query.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function setKeysForSaveQuery($query)
    {
        $query->where($this->getKeyName(), '=', $this->getKeyForSaveQuery());
        return $query;
    }

    /**
     * Get the value of the model's primary key for saving.
     *
     * @return mixed
     */
    protected function getKeyForSaveQuery()
    {
        return $this->original[$this->getKeyName()] ?? $this->getKey();
    }

    // ========================================
    // RELATIONSHIPS
    // ========================================
 
    /**
     * Get the agent who made the call.
     */
    public function agent()
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    /**
     * Get the script used in the call.
     */
    public function script()
    {
        return $this->belongsTo(CallScript::class, 'script_id');
    }

    /**
     * Get the reviews for the call record.
     */
    public function reviews()
    {
        return $this->hasMany(CallReview::class, 'call_record_id');
    }

    /**
     * Get the activities related to the call record.
     */
    public function activities()
    {
        return $this->hasMany(CallActivity::class, 'call_record_id');
    }

    /**
     * Get the training records for the call.
     */
    public function trainingRecords()
    {
        return $this->hasMany(AgentTrainingRecord::class, 'call_record_id');
    }

    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope a query to only include calls by a specific agent.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $agentId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByAgent($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    /**
     * Scope a query to only include calls for a specific lead.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $leadId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId);
    }

    /**
     * Scope a query to only include calls with a specific outcome.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $outcome
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByOutcome($query, $outcome)
    {
        return $query->where('outcome', $outcome);
    }

    /**
     * Scope a query to only include calls with a specific status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include outbound calls.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOutbound($query)
    {
        return $query->where('call_direction', 'outbound');
    }

    /**
     * Scope a query to only include inbound calls.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInbound($query)
    {
        return $query->where('call_direction', 'inbound');
    }

    /**
     * Scope a query to only include completed calls.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include calls with reviews.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithReviews($query)
    {
        return $query->has('reviews');
    }

    /**
     * Scope a query to only include calls from today.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope a query to only include calls from this week.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    /**
     * Scope a query to only include calls from this month.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeThisMonth($query)
    {
        return $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
    }

    // ========================================
    // ACCESSORS & MUTATORS
    // ========================================

    /**
     * Get the formatted duration of the call.
     *
     * @return string
     */
    public function getDurationFormattedAttribute()
    {
        if (!$this->duration_seconds) {
            return '00:00';
        }

        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    /**
     * Get the outcome label in Arabic.
     *
     * @return string
     */ 

    /**
     * Get the outcome badge HTML.
     *
     * @return string
     */ 

    /**
     * Get the status badge HTML.
     *
     * @return string
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'completed' => '<span class="badge bg-success">مكتمل</span>',
            'missed' => '<span class="badge bg-danger">فات</span>',
            'scheduled' => '<span class="badge bg-warning">مجدول</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-light">غير معروف</span>';
    }

    /**
     * Get the direction badge HTML.
     *
     * @return string
     */
    public function getDirectionBadgeAttribute()
    {
        $badges = [
            'inbound' => '<span class="badge bg-info">داخلية</span>',
            'outbound' => '<span class="badge bg-primary">خارجية</span>',
        ];

        return $badges[$this->call_direction] ?? '<span class="badge bg-light">غير معروف</span>';
    }

    /**
     * Get the agent self-rating as stars HTML.
     *
     * @return string
     */
    public function getAgentSelfRatingStarsAttribute()
    {
        if (!$this->agent_self_rating) {
            return '';
        }

        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->agent_self_rating 
                ? '<i class="fas fa-star text-warning"></i>' 
                : '<i class="far fa-star text-muted"></i>';
        }

        return $stars;
    }

    // ========================================
    // CUSTOM METHODS
    // ========================================

    /**
     * Check if the call has been reviewed.
     *
     * @return bool
     */
    public function hasBeenReviewed()
    {
        return $this->reviews()->count() > 0;
    }

    /**
     * Get the average review score.
     *
     * @return float|null
     */
    public function getAverageReviewScore()
    {
        return $this->reviews()->avg('quality_score');
    }

    /**
     * Mark the call as requiring follow-up.
     *
     * @return bool
     */
    public function markFollowUpRequired()
    {
        return $this->update(['follow_up_required' => true]);
    }

    /**
     * Mark the call as not requiring follow-up.
     *
     * @return bool
     */
    public function markFollowUpCompleted()
    {
        return $this->update(['follow_up_required' => false]);
    }

    /**
     * Get the call duration in minutes.
     *
     * @return float
     */
    public function getDurationInMinutesAttribute()
    {
        return $this->duration_seconds ? round($this->duration_seconds / 60, 2) : 0;
    }

    /**
     * Check if the call was successful (confirmed or interested).
     *
     * @return bool
     */
    public function wasSuccessful()
    {
        return in_array($this->outcome, ['confirmed', 'interested', 'vip']);
    }

    /**
     * Check if the call needs follow-up.
     *
     * @return bool
     */
    public function needsFollowUp()
    {
        return $this->follow_up_required && $this->next_call_date && $this->next_call_date->isFuture();
    }

    /**
     * Get the call summary.
     *
     * @return string
     */
    public function getSummaryAttribute()
    {
        $summary = __('Call with :name', ['name' => $this->lead->full_name ?? 'Unknown']);
        $summary .= ' | ' . __('Duration: :duration', ['duration' => $this->duration_formatted]);
        $summary .= ' | ' . __('Outcome: :outcome', ['outcome' => $this->outcome_label]);
        
        return $summary;
    }

    /**
     * Get the agent name.
     *
     * @return string
     */
    public function getAgentNameAttribute()
    {
        return $this->agent ? $this->agent->full_name : __('Unknown Agent');
    }

    /**
     * Get the lead name.
     *
     * @return string
     */
    public function getLeadNameAttribute()
    {
        return $this->lead ? $this->lead->full_name : __('Unknown Lead');
    }

    /**
     * Get the script title.
     *
     * @return string
     */
    public function getScriptTitleAttribute()
    {
        return $this->script ? ($this->script->title ?? __('No Script')) : __('No Script');
    }
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = Str::orderedUuid()->toString();
        });
    }

    // ✅ العلاقات
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }
   
    // ✅ إضافة العلاقة العكسية مع LeadPaymentPolicy
    public function leadPaymentPolicy(): HasOne
    {
        return $this->hasOne(LeadPaymentPolicy::class, 'call_record_id', 'id');
    }
   
    // ✅ Helper Methods
    public function hasPaymentPolicy(): bool
    {
        return $this->leadPaymentPolicy()->exists();
    }

    public function getPaymentPolicyStatusAttribute(): ?string
    {
        return $this->leadPaymentPolicy?->status;
    }  
}