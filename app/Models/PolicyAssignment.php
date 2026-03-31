<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PolicyAssignment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'policy_id',
        'assignable_id',
        // ✅ لا نضيف assignable_type لأنه غير موجود في الجدول
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid();
            }

            if (auth()->check() && empty($model->created_by)) {
                $model->created_by = auth()->user()->uuid;
            }
        });
    }

    /**
     * ✅ العلاقة: السياسة المرتبطة (بسيطة - ليست polymorphic)
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(AttendancePolicy::class, 'policy_id', 'id');
    }

    /**
     * ✅ العلاقة: الموظف المعين (بسيطة - ليست polymorphic)
     * بما أن assignable_type دائماً Staff، نستخدم belongsTo مباشر
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'assignable_id', 'id');
    }

    /**
     * ✅ Scope: جلب تعيينات لموظف معين (بدون الحاجة لـ assignable_type)
     */
    public function scopeForStaff($query, $staffId)
    {
        return $query->where('assignable_id', $staffId);
    }

    /**
     * ✅ دالة مساعدة: إنشاء تعيين سياسة لموظف
     */
    public static function assignPolicyToStaff(string $policyId, string $staffId): self
    {
        return static::create([
            'policy_id' => $policyId,
            'assignable_id' => $staffId,
            // لا نمرر assignable_type لأنه غير موجود في الجدول
        ]);
    }
}