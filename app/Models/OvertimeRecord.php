<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OvertimeRecord extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'staff_id',
        'overtime_date',
        'start_time',
        'end_time',
        'hours',
        'status',
        'reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'overtime_date' => 'date',
        'start_time' => 'datetime:Y-m-d H:i:s',
        'end_time' => 'datetime:Y-m-d H:i:s',
        'hours' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // توليد UUID إذا لم يكن موجوداً
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'uuid');
    }
    
    public function approver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'uuid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}