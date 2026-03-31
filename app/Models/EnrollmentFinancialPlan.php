<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EnrollmentFinancialPlan extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'enrollment_id', 'assessment_id', 'policy_id', 
        'total_amount_after_discount', 'plan_type'
    ];

    protected $casts = [
        'total_amount_after_discount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
  

    /**
     * ✅ تم تعديل اسم الدالة من policy إلى paymentPolicy
     * ليتطابق مع الاستخدام في الـ Controller
     */
    public function paymentPolicy(): BelongsTo
    {
        return $this->belongsTo(PaymentPolicy::class, 'policy_id', 'id');
    }  

    // ✅ توليد UUID تلقائيًا عند الإنشاء
    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // ==================== ✅ العلاقات (Relationships) ====================

    /**
     * ✅ العلاقة مع Enrollment
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id', 'id');
    }

    /**
     * ✅ العلاقة مع PaymentPolicy (هذه هي الناقصة!)
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(PaymentPolicy::class, 'policy_id', 'id');
    }

    /**
     * ✅ العلاقة مع FinancialAssessment
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(FinancialAssessment::class, 'assessment_id', 'id');
    }

    /**
     * ✅ العلاقة مع PaymentInstallments (الأقساط)
     */
    public function installments(): HasMany
    {
        return $this->hasMany(PaymentInstallment::class, 'financial_plan_id', 'id');
    }

    // ==================== ✅ Helper Methods ====================

    /**
     * ✅ هل الخطة مدفوعة بالكامل؟
     */
    public function getIsPaidAttribute(): bool
    {
        return $this->installments()
            ->where('status', '!=', 'paid')
            ->exists() === false;
    }

    /**
     * ✅ إجمالي ما تم سداده
     */
    public function getTotalPaidAttribute(): float
    {
        return $this->installments()
            ->where('status', 'paid')
            ->sum('amount');
    }

    /**
     * ✅ المتبقي للسداد
     */
    public function getRemainingAttribute(): float
    {
        return $this->total_amount_after_discount - $this->total_paid;
    }

}