<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Instructor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'first_name', 'last_name',
        'email', 'phone',
        'bio_ar', 'bio_en',
        'hourly_rate', 'session_rate', // ← أضف هذه
        'bank_account',                // ← أضف هذه
        'avatar',
        'created_by',
        'admin_id',                    // ← أضف هذه
        'is_active',
    ];

    // 👇 أضف هذه التحويلات
    protected $casts = [
        'is_active' => 'boolean',
        'hourly_rate' => 'decimal:2',
        'session_rate' => 'decimal:2',
    ];

    protected $keyType = 'string';
    public $incrementing = false;
 

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid();
            }
        });
    }
    public function adminAccount(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'uuid');
    }
    // العلاقات
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function courseInstances(): HasMany
    {
        return $this->hasMany(CourseInstance::class, 'instructor_id', 'id');
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class, 'instructor_id', 'id');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    // ثنائي اللغة
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getBioAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"bio_{$locale}"} ?? $this->bio_en;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}