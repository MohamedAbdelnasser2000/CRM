<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * نموذج يمثل العلاقة بين مثيل المقرر والموظفين (المدرسين).
 * 
 * - كل صف يشير إلى: مثيل مقرر + موظف + دوره في الكورس
 * - يحتوي على بيانات إضافية: الدور، عدد الساعات
 */
class CourseInstanceStaff extends Model
{
    use HasFactory;

    protected $table = 'course_instance_staff';

    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * السماح بتعيين حقول الجدول عبر mass assignment.
     */
    protected $fillable = [
        'id',
        'course_instance_id',
        'staff_id',
        'role',
        'total_hours',
    ];

    protected $casts = [
        'total_hours' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    /**
     * العلاقات
     */

    /**
     * المثيل المرتبط
     */
    public function courseInstance(): BelongsTo
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id', 'id');
    }

    /**
     * الموظف المرتبط
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    /**
     * التحقق من عدم التكرار
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (self::where('course_instance_id', $model->course_instance_id)
                ->where('staff_id', $model->staff_id)
                ->exists()) {
                throw new ValidationException(
                    null,
                    ['staff_id' => ['هذا الموظف مضاف بالفعل لهذا الكورس']]
                );
            }
        });
    }
}