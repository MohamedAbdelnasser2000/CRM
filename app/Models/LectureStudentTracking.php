<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute; // ✅ للتعامل مع Accessors/Mutators الحديثة

class LectureStudentTracking extends Model
{
    use SoftDeletes;

    protected $table = 'lecture_student_tracking';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'lecture_id', 'student_id',
        'is_attended', 'attended_at', 'attendance_method',
        'assignment_submission', 'submitted_at', 
        'assignment_grade', 'assignment_max_grade', // ✅ تمت الإضافة
        'instructor_feedback', 'assignment_status', 'admin_notes',
    ];

    protected $casts = [
        'attended_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_attended' => 'boolean',
        'assignment_grade' => 'decimal:2',
        'assignment_max_grade' => 'decimal:2', // ✅ تمت الإضافة
    ];

    // ✅ إضافة الحقول المحسوبة تلقائياً عند التحويل إلى Array/JSON
    protected $appends = ['assignment_percentage', 'grade_display'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }

    // ==================== العلاقات ====================

    public function lecture(): BelongsTo
    {
        return $this->belongsTo(Lecture::class, 'lecture_id', 'id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'attachable_id', 'id')
                    ->where('attachable_type', self::class);
    }
 

    // ==================== Scopes ====================

    /**
     * فلتر للطلاب الذين قدموا الواجب فقط
     */
    public function scopeSubmitted($query)
    {
        return $query->whereNotNull('assignment_submission');
    }

    /**
     * فلتر للطلاب الذين حصلوا على درجة
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('assignment_grade');
    }

    /**
     * ترتيب حسب النسبة المئوية تنازلياً
     */
    public function scopeOrderByPercentage($query, $direction = 'desc')
    {
        // ملاحظة: للفرز الحقيقي يفضل استخدام orderByRaw في الاستعلام
        return $query->orderBy('assignment_grade', $direction);
    }

    // =================️ Helper Methods ====================

    /**
     * التحقق مما إذا كانت الدرجة مُدخلة
     */
    public function hasGrade(): bool
    {
        return $this->assignment_grade !== null;
    }

    /**
     * التحقق مما إذا كان الواجب مُسلّم
     */
    public function isSubmitted(): bool
    {
        return !empty($this->assignment_submission);
    }

    /**
     * الحصول على لون الحالة للعرض (مفيد في الـ UI)
     * أخضر: ممتاز، أصفر: متوسط، أحمر: ضعيف
     */
    public function getGradeColor(): string
    {
        $percentage = $this->assignment_percentage;
        
        if ($percentage === null) return 'gray';
        if ($percentage >= 85) return 'green';    // ممتاز
        if ($percentage >= 70) return 'blue';     // جيد جداً
        if ($percentage >= 50) return 'yellow';   // مقبول
        return 'red';                             // ضعيف
    }
    // في App/Models/LectureStudentTracking.php

protected function assignmentPercentage(): Attribute
{
    return Attribute::make(
        get: fn ($value) => 
            $this->lecture?->assignment_max_grade && $this->assignment_grade !== null 
                ? round(($this->assignment_grade / $this->lecture->assignment_max_grade) * 100, 2) 
                : null,
    );
}

protected function gradeDisplay(): Attribute
{
    return Attribute::make(
        get: fn ($value) => 
            $this->assignment_grade !== null 
                ? "{$this->assignment_grade} / {$this->lecture?->assignment_max_grade}" 
                : 'غير مُدرجة',
    );
}
}