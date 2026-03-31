<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphMany}; // ✅ الاستيراد الصحيح

class SalaryBonus extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'staff_id', 'title', 'type', 'amount',
        'is_taxable', 'bonus_date', 'status', 'description',
        'approved_by', 'created_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_taxable' => 'boolean',
        'bonus_date' => 'date',
    ];
// في آخر الـ Model، قبل الـ Scopes

protected $appends = ['type_label', 'status_label'];

/**
 * ملصق نوع المكافأة (عربي)
 */
public function getTypeLabelAttribute(): string
{
    return [
        'performance' => __('HR.Performance'),
        'holiday' => __('HR.Holiday'),
        'achievement' => __('HR.Achievement'),
        'commission' => __('HR.Commission'),
        'other' => __('HR.Other'),
    ][$this->type] ?? $this->type;
}
/**
 * العلاقة مع بنود قسائم الراتب (لمنع إضافة المكافأة مرتين)
 */
 
public function payslipItems(): MorphMany
{
    return $this->morphMany(PayslipItem::class, 'reference');
}
/**
 * ملصق حالة المكافأة (عربي)
 */
public function getStatusLabelAttribute(): string
{
    return [
        'pending' => __('HR.Pending'),
        'approved' => __('HR.Approved'),
        'paid' => __('HR.Paid'),
        'cancelled' => __('HR.Cancelled'),
    ][$this->status] ?? $this->status;
}
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Staff::class, 'staff_id', 'id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'approved_by', 'uuid');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by', 'uuid');
    }

    public function scopeApproved($query) { return $query->where('status', 'approved'); }
    public function scopePending($query) { return $query->where('status', 'pending'); }
    public function scopePaid($query) { return $query->where('status', 'paid'); }


    /**
     * ✅ Scope: مكافآت قسم معين
     */
    public function scopeForDepartment($query, $departmentId)
    {
        return $query->whereHas('staff', function ($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        });
    }

    /**
     * ✅ هل يمكن تعديل هذه المكافأة؟
     */
    public function isEditable(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * ✅ هل يمكن حذف هذه المكافأة؟
     */
    public function isDeletable(): bool
    {
        return $this->status === 'pending';
    }
}