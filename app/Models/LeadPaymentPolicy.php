<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LeadPaymentPolicy extends Model
{
    // ✅ إعدادات الجدول والمفتاح الأساسي
    protected $table = 'lead_payment_policies';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    // ✅ الحقول القابلة للتعبئة (مع إضافة id)
    protected $fillable = [
        'id',
        'lead_id',
        'payment_policy_id',
        'agent_id',
        'call_record_id',
        'requirement_documents',
        'requirement_interview',
        'policy_notes',
        'policy_followup_date',
        'status',
        'outcome',
        'reviewed_by',
        'reviewed_at',
        'created_at',
        'updated_at',
    ];

    // ✅ تحويلات الحقول
    protected $casts = [
        'requirement_documents' => 'boolean',
        'requirement_interview' => 'boolean',
        'policy_followup_date' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    // ✅ توليد UUID تلقائيًا عند إنشاء سجل جديد
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    // ==================== العلاقات ====================

    /**
     * العلاقة مع الليد
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }

    /**
     * العلاقة مع سياسة الدفع
     */
    public function paymentPolicy(): BelongsTo
    {
        return $this->belongsTo(PaymentPolicy::class, 'payment_policy_id', 'id');
    }

    /**
     * العلاقة مع الوكيل (الربط بـ admins.uuid)
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    /**
     * العلاقة مع سجل المكالمة
     */
    public function callRecord(): BelongsTo
    {
        return $this->belongsTo(CallRecord::class, 'call_record_id', 'id');
    }

    /**
     * العلاقة مع المراجع (الربط بـ admins.uuid)
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by', 'uuid');
    }

    // ==================== Accessors ====================

    /**
     * الحصول على تسمية الحالة حسب اللغة
     */
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'pending_admin_review' => ['ar' => 'قيد المراجعة', 'en' => 'Pending Review'],
            'approved' => ['ar' => 'موافق', 'en' => 'Approved'],
            'rejected' => ['ar' => 'مرفوض', 'en' => 'Rejected'],
            'requirements_met' => ['ar' => 'تم الاستيفاء', 'en' => 'Requirements Met'],
            'requirements_not_met' => ['ar' => 'لم يستوفَ', 'en' => 'Requirements Not Met'],
        ];

        $label = $labels[$this->status] ?? ['ar' => $this->status, 'en' => $this->status];
        return $label[app()->getLocale()] ?? $label['en'];
    }

    /**
     * الحصول على كلاس الـ Badge للحالة
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'approved', 'requirements_met' => 'bg-success',
            'rejected' => 'bg-danger',
            'requirements_not_met' => 'bg-warning text-dark',
            'pending_admin_review' => 'bg-info text-dark',
            default => 'bg-secondary',
        };
    }

    /**
     * الحصول على أيقونة الحالة
     */
    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'approved' => 'fas fa-check-circle',
            'rejected' => 'fas fa-times-circle',
            'requirements_met' => 'fas fa-check-double',
            'requirements_not_met' => 'fas fa-exclamation-triangle',
            'pending_admin_review' => 'fas fa-clock',
            default => 'fas fa-question-circle',
        };
    }

    /**
     * التحقق مما إذا كانت السياسة قيد المراجعة
     */
    public function isPendingReview(): bool
    {
        return $this->status === 'pending_admin_review';
    }

    /**
     * التحقق مما إذا كانت السياسة موافق عليها
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * التحقق مما إذا كانت السياسة مرفوضة
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // ==================== Scopes ====================

    /**
     * فلترة السجلات قيد المراجعة
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', 'pending_admin_review');
    }

    /**
     * فلترة السجلات الموافق عليها
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * فلترة السجلات المرفوضة
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * فلترة السجلات حسب الوكيل
     */
    public function scopeByAgent($query, $agentUuid)
    {
        return $query->where('agent_id', $agentUuid);
    }

    /**
     * فلترة السجلات حسب الليد
     */
    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId);
    }

    /**
     * فلترة السجلات حسب سجل المكالمة
     */
    public function scopeByCallRecord($query, $callRecordId)
    {
        return $query->where('call_record_id', $callRecordId);
    }

    /**
     * فلترة السجلات النشطة فقط (غير المرفوضة)
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['rejected', 'cancelled']);
    }

    /**
     * فلترة السجلات التي تتطلب متابعة
     */
    public function scopeRequiresFollowup($query)
    {
        return $query->whereNotNull('policy_followup_date')
                    ->where('status', 'pending_admin_review');
    }

    // ==================== Methods ====================

    /**
     * تحديث حالة السياسة
     */
    public function updateStatus(string $newStatus, ?string $reviewedBy = null): bool
    {
        $validStatuses = [
            'pending_admin_review',
            'approved',
            'rejected',
            'requirements_met',
            'requirements_not_met',
        ];

        if (!in_array($newStatus, $validStatuses)) {
            return false;
        }

        $this->status = $newStatus;
        
        if ($reviewedBy && in_array($newStatus, ['approved', 'rejected'])) {
            $this->reviewed_by = $reviewedBy;
            $this->reviewed_at = now();
        }
        
        return $this->save();
    }

    /**
     * الموافقة على السياسة
     */
    public function approve(?string $reviewedBy = null): bool
    {
        return $this->updateStatus('approved', $reviewedBy);
    }

    /**
     * رفض السياسة
     */
    public function reject(?string $reviewedBy = null): bool
    {
        return $this->updateStatus('rejected', $reviewedBy);
    }

    /**
     * تعيين تاريخ المتابعة
     */
    public function setFollowupDate($date): bool
    {
        $this->policy_followup_date = $date;
        return $this->save();
    }

    /**
     * التحقق مما إذا كانت السياسة تتطلب مستندات
     */
    public function requiresDocuments(): bool
    {
        return (bool) $this->requirement_documents;
    }

    /**
     * التحقق مما إذا كانت السياسة تتطلب مقابلة
     */
    public function requiresInterview(): bool
    {
        return (bool) $this->requirement_interview;
    }

    /**
     * الحصول على ملاحظات السياسة
     */
    public function getNotes(): ?string
    {
        return $this->policy_notes;
    }

    /**
     * التحقق مما إذا كانت السياسة من نوع منحة
     */
    public function isScholarship(): bool
    {
        return $this->paymentPolicy?->policy_type === 'scholarship';
    }

    /**
     * التحقق مما إذا كانت السياسة من نوع تقسيط
     */
    public function isInstallment(): bool
    {
        return $this->paymentPolicy?->policy_type === 'installment_plan';
    }

    /**
     * التحقق مما إذا كانت السياسة دفعة كاملة
     */
    public function isFullPayment(): bool
    {
        return $this->paymentPolicy?->policy_type === 'full_payment';
    }
}