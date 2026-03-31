<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_instance_id',
        'paid_amount',
        'payment_status',
        'enrollment_status',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    public function courseInstance()
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id', 'id');
    }

    /**
     * العلاقة مع الخطة المالية (عكس العلاقة في EnrollmentFinancialPlan)
     */
    public function financialPlan(): HasOne
    {
        return $this->hasOne(EnrollmentFinancialPlan::class, 'enrollment_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('enrollment_status', '!=', 'dropped');
    }
 
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function getRemainingAmountAttribute()
    {
        // تأكد من وجود خطة مالية أو سعر قبل الحساب لتجنب الأخطاء
        if (!$this->courseInstance || !$this->courseInstance->final_price) {
            return 0;
        }
        return $this->courseInstance->final_price - $this->paid_amount;
    }
    /**
     * ✅ العلاقة مع التحويلات المالية المرتبطة بهذا التسجيل
     */
    public function transferredFunds()
    {
        return $this->hasMany(TransferredFund::class, 'enrollment_id', 'id');
    }
}