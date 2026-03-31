<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
 use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphMany,HasMany }; // ✅ الاستيراد الصحيح

class SalaryDeduction extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'staff_id', 'title', 'type', 'total_amount',
        'deducted_amount', 'remaining_amount', 'is_installment',
        'installments_count', 'installment_value', 'start_date',
        'end_date', 'reason', 'status', 'approved_by', 'approved_at',
        'created_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'deducted_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'installment_value' => 'decimal:2',
        'is_installment' => 'boolean',
        'installments_count' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'status' => 'string',
    ];

    protected $appends = ['type_label', 'status_label', 'progress_percentage'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
public function installments(): HasMany
{
    return $this->hasMany(SalaryDeductionInstallment::class, 'deduction_id', 'id');
}

public function payslipItems(): MorphMany
{
    return $this->morphMany(PayslipItem::class, 'reference');
}
    // Relations
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'uuid');
    } 
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // Accessors
    public function getTypeLabelAttribute(): string
    {
        return [
            'loan' => __('HR.Loan'),
            'absence' => __('HR.Absence'),
            'late_arrival' => __('HR.LateArrival'),
            'penalty' => __('HR.Penalty'),
            'advance' => __('HR.Advance'),
            'other' => __('HR.Other'),
        ][$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'active' => __('HR.Active'),
            'completed' => __('HR.Completed'),
            'cancelled' => __('HR.Cancelled'),
        ][$this->status] ?? $this->status;
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_amount <= 0) {
            return 0;
        }
        return round(($this->deducted_amount / $this->total_amount) * 100, 1);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByStaff($query, string $staffId)
    {
        return $query->where('staff_id', $staffId);
    }

    // Helper Methods
    public function isCompleted(): bool
    {
        return $this->status === 'completed' || $this->remaining_amount <= 0;
    }

    public function getNextInstallmentDate(): ?string
    {
        if (!$this->is_installment || $this->isCompleted()) {
            return null;
        }
        // يمكن تطوير هذا المنطق لحساب تاريخ القسط التالي
        return $this->start_date?->copy()->addMonth()->format('Y-m-d');
    }
}