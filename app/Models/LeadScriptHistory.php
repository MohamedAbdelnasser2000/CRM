<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadScriptHistory extends Model
{ 
    /**
     * اسم الجدول في قاعدة البيانات (مفرد وليس جمع)
     */
    protected $table = 'lead_script_history';

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'lead_id',
        'script_id',
        'assigned_by',
        'used_by_agent',
        'call_record_id',
        'assignment_type',
        'status',
        'assigned_at',
        'used_at',
        'skipped_at',
        'assignment_notes',
        'agent_feedback',
        'effectiveness_rating',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'used_at' => 'datetime',
        'skipped_at' => 'datetime',
        'effectiveness_rating' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }
            if (empty($model->assigned_at)) {
                $model->assigned_at = now();
            }
        });
    }

    // ============ العلاقات ============

    /**
     * العلاقة مع الليد
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }

    /**
     * العلاقة مع السكريبت
     */
    public function script(): BelongsTo
    {
        return $this->belongsTo(CallScript::class, 'script_id', 'id');
    }
// في ملف LeadScriptHistory.php

// ✅ إضافة دوال لتحديث الحالة
public function markAsUsed($callRecordId, $agentId)
{
    return $this->update([
        'status' => 'used',
        'call_record_id' => $callRecordId,
        'used_by_agent' => $agentId,
        'used_at' => now(),
    ]);
}

public function markAsOverridden()
{
    return $this->update([
        'status' => 'overridden',
        'skipped_at' => now(),
    ]);
}

public function markAsSkipped()
{
    return $this->update([
        'status' => 'skipped',
        'skipped_at' => now(),
    ]);
}

// ✅ إضافة دالة للحصول على السكريبت الفعلي
public function getActualScript()
{
    return $this->script;
}

// ✅ إضافة دالة للتحقق مما إذا كان السكريبت لا يزال صالحاً
public function isValid()
{
    return $this->status === 'assigned' && !$this->skipped_at;
}
    /**
     * من قام بتعيين السكريبت
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_by', 'uuid');
    }

    /**
     * الوكيل الذي استخدم السكريبت
     */
    public function usedByAgent(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'used_by_agent', 'uuid');
    }

    /**
     * سجل المكالمة المرتبط
     */
    public function callRecord(): BelongsTo
    {
        return $this->belongsTo(CallRecord::class, 'call_record_id', 'id');
    }

    // ============ Scopes ============

    /**
     * السكريبتات المستخدمة فقط
     */
    public function scopeUsed($query)
    {
        return $query->where('status', 'used');
    }

    /**
     * حسب الليد
     */
    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId)->orderBy('assigned_at', 'desc');
    }

    /**
     * حسب السكريبت
     */
    public function scopeByScript($query, $scriptId)
    {
        return $query->where('script_id', $scriptId);
    }

    /**
     * السكريبتات المخصصة فقط
     */
    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }
}