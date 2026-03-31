<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Payslip extends Model
{
    use SoftDeletes;

    // ═══════════════════════════════════════════════════════════
    // ⚙️ إعدادات الموديل الأساسية
    // ═══════════════════════════════════════════════════════════
    
    protected $table = 'payslips';
    
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'staff_id',
        'payroll_cycle_id',
        'salary_structure_id',
        
        // 💰 القيم المالية
        'gross_salary',
        'total_allowances',
        'total_deductions',
        'total_bonuses',
        'net_salary',
        
        // 📊 بيانات الحضور المؤثرة
        'working_days',
        'absent_days',
        'leave_days',
        'overtime_hours',
        'overtime_pay',
        
        // ✅ الحالة والتحكم
        'status',
        'is_locked',
        'notes',
        
        // 👥 التتبع
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected $casts = [
        // الأرقام العشرية
        'gross_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_bonuses' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        
        // البوليانات
        'is_locked' => 'boolean',
        
        // التواريخ
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'employee_name',
        'employee_number',
        'department_name',
        'payment_status',
        'is_paid',
        'formatted_net_salary',
        'attendance_summary',
        'summary'
    ]; 
    // ═══════════════════════════════════════════════════════════
    // 🔄 التهيئة التلقائية (UUID)
    // ═══════════════════════════════════════════════════════════
    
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
    // 🔗 العلاقات (Relationships)
    // ═══════════════════════════════════════════════════════════

    /**
     * الموظف صاحب القسيمة
     */ 
public function staff(): BelongsTo
{
    return $this->belongsTo(Staff::class, 'staff_id', 'id');
}

public function structure(): BelongsTo
{
    return $this->belongsTo(SalaryStructure::class, 'salary_structure_id', 'id');
}

public function cycle(): BelongsTo
{
    return $this->belongsTo(PayrollCycle::class, 'payroll_cycle_id', 'id');
}  
// أضف الـ Accessors دي عشان تعرض القيم بشكل صحيح


public function getAttendanceSummaryAttribute(): array
{
    return [
        'working_days' => $this->working_days ?? 0,
        'absent_days' => $this->absent_days ?? 0,
        'leave_days' => $this->leave_days ?? 0,
        'total_days' => ($this->working_days ?? 0) + ($this->absent_days ?? 0) + ($this->leave_days ?? 0),
    ];
}
    /**
     * المسؤول الذي اعتمد القسيمة
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'approved_by', 'uuid');
    }

    /**
     * المسؤول الذي أنشأ القسيمة
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by', 'uuid');
    }

    /**
     * بنود القسيمة التفصيلية (رواتب، بدلات، خصومات)
     */
    public function items(): HasMany
    {
        return $this->hasMany(PayslipItem::class, 'payslip_id', 'id')
                    ->orderBy('type')
                    ->orderBy('category')
                    ->orderBy('item_name');
    }

    /**
     * سجل الدفع المرتبط بالقسيمة (لو تم الدفع)
     */
    public function payment(): HasOne
    {
        return $this->hasOne(SalaryPayment::class, 'payslip_id', 'id')->withTrashed();
    }

    /**
     * الخصومات المطبقة على هذه القسيمة
     */
    public function appliedDeductions(): HasMany
    {
        return $this->hasMany(\App\Models\SalaryDeduction::class, 'payslip_id', 'id');
    }

    /**
     * المكافآت المطبقة على هذه القسيمة
     */
    public function appliedBonuses(): HasMany
    {
        return $this->hasMany(\App\Models\SalaryBonus::class, 'payslip_id', 'id');
    }

    // ═══════════════════════════════════════════════════════════
    // 🎭 Accessors & Attributes
    // ═══════════════════════════════════════════════════════════
    public function payslipItems(): HasMany
{
    return $this->hasMany(PayslipItem::class, 'payslip_id', 'id');
}

public function salaryStructure(): BelongsTo
{
    return $this->belongsTo(SalaryStructure::class, 'salary_structure_id', 'id');
}
   
    /**
     * اسم الموظف الكامل
     */
    protected function employeeName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->staff?->full_name ?? 'N/A',
        );
    }

    /**
     * الرقم الوظيفي للموظف
     */
    protected function employeeNumber(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->staff?->employee_number ?? 'N/A',
        );
    }

    /**
     * اسم قسم الموظف
     */
    protected function departmentName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->staff?->department?->name_ar 
                        ?? $this->staff?->department?->name_en 
                        ?? 'غير محدد',
        );
    }

    /**
     * حالة الدفع (نصية)
     */
    protected function paymentStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->status === 'paid') return 'مدفوع';
                if ($this->status === 'approved') return 'معتمد - بانتظار الدفع';
                if ($this->status === 'draft') return 'مسودة';
                if ($this->status === 'cancelled') return 'ملغي';
                return 'غير معروف';
            },
        );
    }

    /**
     * هل تم دفع الراتب؟ (بوليان)
     */
    protected function isPaid(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === 'paid',
        );
    }

    /**
     * صافي الراتب بعد التنسيق (للعرض)
     */
    protected function formattedNetSalary(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format($this->net_salary, 2) . ' ' . (config('settings.currency_symbol') ?? 'EGP'),
        );
    }

    // ═══════════════════════════════════════════════════════════
    // 🔍 Scopes (استعلامات مخصصة)
    // ═══════════════════════════════════════════════════════════

    /**
     * قسائم المسودات
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * قسائم المعتمدة (بانتظار الدفع)
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * قسائم المدفوعة
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * قسائم الملغاة
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * قسائم المقفلة (لا يمكن تعديلها)
     */
    public function scopeLocked($query)
    {
        return $query->where('is_locked', true);
    }

    /**
     * فلترة حسب دورة رواتب معينة
     */
    public function scopeForCycle($query, $cycleId)
    {
        return $query->where('payroll_cycle_id', $cycleId);
    }

    /**
     * فلترة حسب موظف معين
     */
    public function scopeForStaff($query, $staffId)
    {
        return $query->where('staff_id', $staffId);
    }

    /**
     * فلترة حسب قسم معين (عبر علاقة الموظف)
     */
    public function scopeForDepartment($query, $departmentId)
    {
        return $query->whereHas('staff', function ($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        });
    }

    /**
     * فلترة حسب تاريخ محدد (دورة الرواتب)
     */
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereHas('cycle', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate]);
        });
    }

    /**
     * قسائم تحتاج مراجعة (مسودات أو معتمدة)
     */
    public function scopePendingReview($query)
    {
        return $query->whereIn('status', ['draft', 'approved']);
    }

    // ═══════════════════════════════════════════════════════════
    // ⚡ Methods (دوال مساعدة)
    // ═══════════════════════════════════════════════════════════

    /**
     * هل يمكن تعديل هذه القسيمة؟
     */
    public function canBeModified(): bool
    {
        return !$this->is_locked && in_array($this->status, ['draft', 'approved']);
    }

    /**
     * هل يمكن اعتماد هذه القسيمة؟
     */
    public function canBeApproved(): bool
    {
        return $this->status === 'draft' && !$this->is_locked;
    }

    /**
     * هل يمكن دفع هذه القسيمة؟
     */
    public function canBePaid(): bool
    {
        return $this->status === 'approved' && !$this->is_locked && bccomp($this->net_salary, 0, 2) > 0;
    }

    /**
     * اعتماد القسيمة
     */
    public function approve(?string $adminUuid = null): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        return $this->update([
            'status' => 'approved',
            'approved_by' => $adminUuid,
            'approved_at' => now(),
        ]);
    }

    /**
     * دفع القسيمة (وتسجيل عملية الدفع)
     */
    public function markAsPaid(array $paymentData): bool
    {
        if (!$this->canBePaid()) {
            return false;
        }

        // تحديث حالة القسيمة
        $this->update(['status' => 'paid']);

        // إنشاء سجل الدفع
        $paymentData['payslip_id'] = $this->id;
        $paymentData['paid_amount'] ??= $this->net_salary;
        $paymentData['payment_date'] ??= now()->format('Y-m-d');
        
        return $this->payment()->create($paymentData);
    }

    /**
     * إلغاء القسيمة
     */
    public function cancel(string $reason = null): bool
    {
        if ($this->status === 'paid') {
            return false; // لا يمكن إلغاء قسيمة مدفوعة
        }

        $note = $reason ? ($this->notes . "\n[Cancelled: {$reason}]") : $this->notes;
        
        return $this->update([
            'status' => 'cancelled',
            'notes' => $note,
            'is_locked' => true,
        ]);
    }

    /**
     * قفل القسيمة لمنع التعديل
     */
    public function lock(): bool
    {
        return $this->update(['is_locked' => true]);
    }

    /**
     * فتح القسيمة للتعديل
     */
    public function unlock(): bool
    {
        if ($this->status === 'paid') {
            return false; // لا يمكن فتح قسيمة مدفوعة
        }
        return $this->update(['is_locked' => false]);
    }

    /**
     * إعادة حساب صافي الراتب (لو تغيرت البنود)
     */
    public function recalculate(): void
    {
        $items = $this->items;
        
        $earnings = $items->where('type', 'earning')->sum('amount');
        $deductions = $items->where('type', 'deduction')->sum('amount');
        
        $this->update([
            'gross_salary' => $earnings,
            'total_deductions' => $deductions,
            'net_salary' => bcsub($earnings, $deductions, 2),
        ]);
    }

    /**
     * الحصول على ملخص القسيمة للعرض
     */
    public function getSummary(): array
    {
        return [
            'employee' => [
                'id' => $this->staff_id,
                'name' => $this->employee_name,
                'number' => $this->employee_number,
                'department' => $this->department_name,
            ],
            'cycle' => [
                'id' => $this->payroll_cycle_id,
                'name' => $this->cycle?->name,
                'period' => $this->cycle ? "{$this->cycle->start_date} to {$this->cycle->end_date}" : null,
            ],
            'financials' => [
                'gross' => $this->gross_salary,
                'allowances' => $this->total_allowances,
                'bonuses' => $this->total_bonuses,
                'deductions' => $this->total_deductions,
                'net' => $this->net_salary,
                'currency' => config('settings.currency_symbol') ?? 'EGP',
            ],
            'attendance' => [
                'working_days' => $this->working_days,
                'absent_days' => $this->absent_days,
                'leave_days' => $this->leave_days,
                'overtime_hours' => $this->overtime_hours,
                'overtime_pay' => $this->overtime_pay,
            ],
            'status' => [
                'current' => $this->status,
                'is_locked' => $this->is_locked,
                'is_paid' => $this->is_paid,
                'approved_at' => $this->approved_at?->format('Y-m-d H:i'),
            ],
        ];
    }

    /**
     * تصدير القسيمة كـ PDF (مهيأ للاستخدام مع DomPDF أو Snappy)
     */
    public function exportToPdf(): string
    {
        // هذه الدالة مهيأة لتُستخدم مع مكتبة مثل barryvdh/laravel-dompdf
        // مثال: 
        // $pdf = PDF::loadView('hr.payslips.pdf', ['payslip' => $this]);
        // return $pdf->download("payslip_{$this->employee_number}_{$this->cycle->name}.pdf");
        
        return route('HR.manager.payroll.payslips.print', $this->id);
    }

    // ═══════════════════════════════════════════════════════════
    // 🔐 سياسات الوصول (للاستخدام مع Gates/Policies)
    // ═══════════════════════════════════════════════════════════

    /**
     * هل يمكن للمستخدم الحالي عرض هذه القسيمة؟
     */
    public function canView(\App\Models\Admin $admin): bool
    {
        // السوبر أدمن يرى كل شيء
        if ($admin->is_super_admin) return true;
        
        // صاحب القسيمة يرى قسيمته
        if ($admin->staffProfile?->id === $this->staff_id) return true;
        
        // مدير القسم يرى قسائم موظفيه
        if ($this->staff?->department?->head_id === $admin->uuid) return true;
        
        // صلاحية عامة
        return $admin->hasPermission('view_payslips');
    }

    /**
     * هل يمكن للمستخدم الحالي تعديل هذه القسيمة؟
     */
    public function canEdit(\App\Models\Admin $admin): bool
    {
        if (!$this->canBeModified()) return false;
        if ($admin->is_super_admin) return true;
        
        return $admin->hasPermission('edit_payslips');
    }

    /**
     * هل يمكن للمستخدم الحالي اعتماد هذه القسيمة؟
     */
    public function canApprove(\App\Models\Admin $admin): bool
    {
        if (!$this->canBeApproved()) return false;
        if ($admin->is_super_admin) return true;
        
        return $admin->hasPermission('approve_payslip');
    }

    /**
     * هل يمكن للمستخدم الحالي دفع هذه القسيمة؟
     */
    public function canPay(\App\Models\Admin $admin): bool
    {
        if (!$this->canBePaid()) return false;
        if ($admin->is_super_admin) return true;
        
        return $admin->hasPermission('create_salary_payments');
    }
}