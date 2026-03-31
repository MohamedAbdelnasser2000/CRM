<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Support\Str;

class PayrollCycle extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'payroll_cycles';

    protected $fillable = [
        'id',
        'name',
        'period_type',
        'start_date',
        'end_date',
        'payment_due_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'payment_due_date' => 'date',
    ];

    protected $appends = ['period_label', 'days_count'];

    /**
     * Boot method for UUID generation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 العلاقات (Relations)
    // ═══════════════════════════════════════════════════════════
    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'payroll_cycle_id', 'id');
    }
    /**
     * العلاقة مع المسؤول الذي أنشأ الدورة
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }
 

    // ═══════════════════════════════════════════════════════════
    // 🔹 Accessors (حقول محسوبة)
    // ═══════════════════════════════════════════════════════════

    /**
     * ملصق نوع الفترة (عربي)
     */
    public function getPeriodLabelAttribute(): string
    {
        return [
            'monthly' => __('HR.Monthly'),
            'weekly' => __('HR.Weekly'),
            'bi-weekly' => __('HR.BiWeekly'),
        ][$this->period_type] ?? __('HR.Monthly');
    }

    /**
     * عدد الأيام في الدورة
     */
    public function getDaysCountAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 Scopes (استعلامات مخصصة)
    // ═══════════════════════════════════════════════════════════

    /**
     * تصفية الدورات النشطة فقط (غير المكتملة أو المقفلة)
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['draft', 'processing']);
    }

    /**
     * تصفية الدورات حسب الحالة
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * تصفية الدورات في سنة معينة
     */
    public function scopeByYear($query, int $year)
    {
        return $query->whereYear('start_date', $year);
    }

    /**
     * تصفية الدورات التي تحتوي على تاريخ معين
     */
    public function scopeContainsDate($query, string $date)
    {
        return $query->whereDate('start_date', '<=', $date)
                    ->whereDate('end_date', '>=', $date);
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 دوال مساعدة (Helper Methods)
    // ═══════════════════════════════════════════════════════════

    /**
     * التحقق إذا كانت الدورة قابلة للتعديل
     */
    public function isEditable(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * التحقق إذا كانت الدورة قابلة للحذف
     */
    public function isDeletable(): bool
    {
        return $this->status === 'draft' && $this->payslips()->count() === 0;
    }

    /**
     * التحقق إذا كانت الدورة جاهزة لتوليد القسائم
     */
    public function canGeneratePayslips(): bool
    {
        return $this->status === 'draft' && 
               $this->start_date && 
               $this->end_date &&
               $this->start_date->lte($this->end_date);
    }

    /**
     * تحديث حالة الدورة
     */
    public function updateStatus(string $newStatus): bool
    {
        $allowedTransitions = [
            'draft' => ['processing', 'locked'],
            'processing' => ['completed', 'locked'],
            'completed' => ['locked'],
            'locked' => [],
        ];

        if (!isset($allowedTransitions[$this->status]) || 
            !in_array($newStatus, $allowedTransitions[$this->status])) {
            return false;
        }

        return $this->update(['status' => $newStatus]);
    }

    /**
     * الحصول على تاريخ استحقاق الدفع مع تنسيق
     */
    public function getFormattedPaymentDueDate(): string
    {
        if (!$this->payment_due_date) {
            return __('HR.NotSet');
        }
        return $this->payment_due_date->translatedFormat('d F Y');
    }

    /**
     * الحصول على فترة الدورة بتنسيق عربي
     */
    public function getFormattedPeriod(): string
    {
        if (!$this->start_date || !$this->end_date) {
            return '-';
        }
        
        $start = $this->start_date->translatedFormat('d F Y');
        $end = $this->end_date->translatedFormat('d F Y');
        
        return "{$start} - {$end}";
    }
}