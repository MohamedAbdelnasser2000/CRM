<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PaymentAssistanceRequest extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'student_id',
        'course_instance_id',
        'agent_id',
        'proposed_policy_id',
        'proposed_scholarship_program_id',
        'status',
        'assistance_type',
        'reason',
        'student_financial_situation',
        'agent_notes',
        'review_notes',
        'rejection_reason',
        'current_paid_amount',
        'current_pending_amount',
        'proposed_discount_percent',
        'proposed_new_amount',
        'submitted_at',
        'reviewed_at',
        'implemented_at',
        'reviewed_by',
        'implemented_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'implemented_at' => 'datetime',
        'current_paid_amount' => 'decimal:2',
        'current_pending_amount' => 'decimal:2',
        'proposed_discount_percent' => 'decimal:2',
        'proposed_new_amount' => 'decimal:2',
    ];

    // ==================== Boot ====================
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            if (empty($model->submitted_at)) {
                $model->submitted_at = now();
            }
        });
    }

    // ==================== العلاقات ====================

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function courseInstance(): BelongsTo
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    public function proposedPolicy(): BelongsTo
    {
        return $this->belongsTo(PaymentPolicy::class, 'proposed_policy_id');
    }

    public function proposedScholarshipProgram(): BelongsTo
    {
        return $this->belongsTo(ScholarshipProgram::class, 'proposed_scholarship_program_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by', 'uuid');
    }

    public function implementer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'implemented_by', 'uuid');
    }

    public function requestDocuments(): HasMany
    {
        return $this->hasMany(PaymentAssistanceRequestDocument::class, 'request_id');
    }

    // ==================== Scopes ====================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeImplemented($query)
    {
        return $query->where('status', 'implemented');
    }

    public function scopeByAgent($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    public function scopeByCourse($query, $courseInstanceId)
    {
        return $query->where('course_instance_id', $courseInstanceId);
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    // ==================== Helper Methods ====================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isImplemented(): bool
    {
        return $this->status === 'implemented';
    }

    public function canBeReviewed(): bool
    {
        return in_array($this->status, ['pending', 'under_review']);
    }

    public function canBeImplemented(): bool
    {
        return $this->status === 'approved';
    }

    public function getStatusBadge(): array
    {
        $badges = [
            'pending' => ['class' => 'bg-warning text-dark', 'label' => __('قيد المراجعة')],
            'under_review' => ['class' => 'bg-info', 'label' => __('تحت المراجعة')],
            'approved' => ['class' => 'bg-success', 'label' => __('موافق عليه')],
            'rejected' => ['class' => 'bg-danger', 'label' => __('مرفوض')],
            'implemented' => ['class' => 'bg-primary', 'label' => __('تم التنفيذ')],
            'cancelled' => ['class' => 'bg-secondary', 'label' => __('ملغي')],
        ];
        return $badges[$this->status] ?? $badges['pending'];
    }

    public function getAssistanceTypeLabel(): string
    {
        $labels = [
            'payment_plan_change' => __('تغيير خطة الدفع'),
            'scholarship_request' => __('طلب منحة'),
            'payment_deferral' => __('تأجيل دفع'),
            'installment_reduction' => __('تقليل قيمة القسط'),
            'full_waiver' => __('إعفاء كامل'),
        ];
        return $labels[$this->assistance_type] ?? $this->assistance_type;
    }
}