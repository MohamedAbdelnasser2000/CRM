<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendancePolicy extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'work_start_time',
        'work_end_time',
        'grace_minutes',
        'enable_breaks',
        'break_start',
        'break_end',
        'description',
        'is_default',
        'working_days', // ← أضفه هنا
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'grace_minutes' => 'integer',
        'enable_breaks' => 'boolean',
        'is_default' => 'boolean',
        'work_start_time' => 'datetime:H:i:s',
        'work_end_time' => 'datetime:H:i:s',
        'break_start' => 'datetime:H:i:s',
        'break_end' => 'datetime:H:i:s',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // تحويل working_days من سلسلة نصية إلى array عند القراءة
    public function getWorkingDaysAttribute($value)
    {
        if (empty($value)) {
            return [];
        }
        return str_split($value);
    }

    // تحويل working_days من array إلى سلسلة نصية عند الحفظ
    public function setWorkingDaysAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['working_days'] = null;
            return;
        }

        // التأكد من أن القيم حروف صحيحة (اختياري لكن موصى به)
        $validCodes = ['A', 'U', 'M', 'T', 'W', 'R', 'F'];
        $filtered = array_filter($value, fn($code) => in_array($code, $validCodes));
        $unique = array_unique($filtered);
        sort($unique); // لتوحيد الترتيب (مثل: A, M, T, U, W)

        $this->attributes['working_days'] = implode('', $unique);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }

            // تعيين created_by تلقائيًا إذا كان المستخدم مسجّل الدخول
            if (auth()->check() && empty($model->created_by)) {
                $model->created_by = auth()->user()->uuid;
            }
        });

        static::updating(function ($model) {
            // تعيين updated_by تلقائيًا
            if (auth()->check()) {
                $model->updated_by = auth()->user()->uuid;
            }
        });
    }

    // العلاقة: من أنشأ السياسة
    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // العلاقة: من عدّل السياسة
    public function updatedBy()
    {
        return $this->belongsTo(Admin::class, 'updated_by', 'uuid');
    }

    // العلاقة: الموظفون المرتبطون بهذه السياسة (إذا كنت تستخدم PolicyAssignment)
    public function assignments()
    {
        return $this->hasMany(PolicyAssignment::class, 'policy_id', 'id');
    }

    // Scope للحصول على السياسة الافتراضية
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }
}