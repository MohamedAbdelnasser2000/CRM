<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendancePermission extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'staff_id',
        'permission_date',
        'from_time',
        'to_time',
        'type',
        'reason',
        'status',
        'approved_by',
        'approved_at',
    ];

    // ✅ إزالة casting الوقت أو جعله string
    protected $casts = [
        'permission_date' => 'date',
        'approved_at' => 'datetime',
        // from_time و to_time تُترك كـ string (لا حاجة لـ casting)
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Str::uuid();
            }
        });
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'uuid')->withDefault();
    }

    public function getTypeLabelAttribute()
    {
        $map = [
            'early_departure' => ['ar' => 'انصراف مبكر', 'en' => 'Early Departure'],
            'late_arrival' => ['ar' => 'وصول متأخر', 'en' => 'Late Arrival'],
            'break_outside' => ['ar' => 'خروج خارج وقت العمل', 'en' => 'Break Outside'],
        ];
        
        $locale = app()->getLocale();
        return $map[$this->type][$locale] ?? $this->type;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}