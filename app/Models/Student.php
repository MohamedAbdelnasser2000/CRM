<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'lead_id',
        'university',
        'faculty',
        'academic_year',
        'student_id_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id', 'id');
    }
    /**
     * الحصول على جميع بيانات الليد
     */
    public function getLeadDataAttribute()
    {
        return $this->lead ? [
            'full_name' => $this->lead->full_name,
            'email' => $this->lead->email,
            'phone' => $this->lead->phone,
            'university' => $this->lead->university,
            'faculty' => $this->lead->faculty,
            'academic_year' => $this->lead->academic_year,
            'major' => $this->lead->major,
            'preferred_course_id' => $this->lead->preferred_course_id,
            'preferred_instance_id' => $this->lead->preferred_instance_id,
        ] : null;
    }

    /**
     * الحصول على اسم الطالب من الليد
     */
    public function getFullNameAttribute()
    {
        return $this->lead->full_name ?? __('Unknown Student');
    }

    /**
     * الحصول على البريد الإلكتروني من الليد
     */
    public function getEmailAttribute()
    {
        return $this->lead->email ?? null;
    }

    /**
     * الحصول على الهاتف من الليد
     */
    public function getPhoneAttribute()
    {
        return $this->lead->phone ?? null;
    }
}