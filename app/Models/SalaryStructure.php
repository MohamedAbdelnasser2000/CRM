<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Support\Str;

class SalaryStructure extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'staff_id', 'payment_frequency', 'basic_salary', 'hourly_rate',
        'expected_days_per_period', 'housing_allowance', 'transport_allowance',
        'other_allowances', 'fixed_deductions', 'notes', 'is_active',
        'created_by', 'updated_by'
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'housing_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'fixed_deductions' => 'decimal:2',
        'is_active' => 'boolean',
        'expected_days_per_period' => 'integer',
    ];

    protected $appends = ['total_gross', 'total_fixed_deductions', 'frequency_label'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
            $model->payment_frequency = $model->payment_frequency ?? 'monthly';
        });
    }

    // Relations
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'updated_by', 'uuid');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'salary_structure_id', 'id');
    }

    // Accessors
    public function getTotalGrossAttribute(): float
    {
        return bcadd(
            bcadd($this->basic_salary, $this->housing_allowance, 2),
            bcadd($this->transport_allowance, $this->other_allowances, 2),
            2
        );
    }

    public function getTotalFixedDeductionsAttribute(): float
    {
        return $this->fixed_deductions;
    }

    public function getFrequencyLabelAttribute(): string
    {
        return [
            'monthly' => __('HR.Monthly'),
            'weekly' => __('HR.Weekly'),
            'daily' => __('HR.Daily'),
            'hourly' => __('HR.Hourly'),
        ][$this->payment_frequency] ?? __('HR.Monthly');
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 حساب الراتب من الحضور الفعلي (محدث للعمال بالساعات)
    // ═══════════════════════════════════════════════════════════

    /**
     * حساب الراتب بناءً على ساعات الحضور الفعلية من staff_attendance
     * 
     * @param string $startDate تاريخ بداية الفترة
     * @param string $endDate تاريخ نهاية الفترة
     * @return array ['hours_worked', 'basic_pay', 'allowances', 'deductions', 'net_salary']
     */
    /**
 * حساب الراتب بناءً على ساعات الحضور الفعلية من staff_attendance
 * 
 * @param string $startDate تاريخ بداية الفترة
 * @param string $endDate تاريخ نهاية الفترة
 * @return array ['hours_worked', 'basic_pay', 'allowances', 'deductions', 'net_salary']
 */
public function calculateSalaryFromAttendance(string $startDate, string $endDate): array
{
    $staffId = $this->staff_id;
    
    // ✅ التأكد من تنسيق التواريخ بشكل صحيح
    $startDate = \Carbon\Carbon::parse($startDate)->format('Y-m-d');
    $endDate = \Carbon\Carbon::parse($endDate)->format('Y-m-d');
    
    // 1️⃣ جلب إجمالي الساعات الفعلية من جدول staff_attendance
    $actualHours = \App\Models\StaffAttendance::where('staff_id', $staffId)
        ->whereBetween('attendance_date', [$startDate, $endDate])
        ->whereIn('status', ['present', 'late', 'overtime'])
        ->whereNotNull('hours_worked') // ✅ تأكد أن hours_worked مش فارغ
        ->sum('hours_worked');
    
    $actualHours = round($actualHours ?? 0, 2);
    
    // 2️⃣ جلب الساعات الإضافية
    $overtimeHours = \App\Models\StaffAttendance::where('staff_id', $staffId)
        ->whereBetween('attendance_date', [$startDate, $endDate])
        ->where('status', 'overtime')
        ->whereNotNull('hours_worked')
        ->sum('hours_worked');
    
    $overtimeHours = round($overtimeHours ?? 0, 2);
    
    // 3️⃣ حساب الأجر الأساسي حسب نوع الدفع
    if ($this->payment_frequency === 'hourly') {
        // ✅ للعمال بالساعات: الساعات الفعلية × سعر الساعة
        $hourlyRate = $this->hourly_rate ?? 0;
        
        if ($hourlyRate > 0 && $actualHours > 0) {
            $basicPay = bcmul($actualHours, $hourlyRate, 2);
            
            // الإضافي يُحسب بـ 1.5 × السعر العادي
            $overtimePay = bcmul($overtimeHours, bcmul($hourlyRate, 1.5, 2), 2);
            $basicPay = bcadd($basicPay, $overtimePay, 2);
        } else {
            $basicPay = 0.00;
        }
    } else {
        // للأنظمة الأخرى (شهري/يومي/أسبوعي)
        $basicPay = $this->calculateBasicPayForOtherFrequencies($actualHours);
    }
    
    // 4️⃣ البدلات (ثابتة للعمال بالساعات)
    $allowances = bcadd(
        bcadd($this->housing_allowance ?? 0, $this->transport_allowance ?? 0, 2),
        $this->other_allowances ?? 0,
        2
    );
    
    // 5️⃣ الخصومات الثابتة
    $deductions = $this->fixed_deductions ?? 0;
    
    // 6️⃣ صافي الراتب
    $netSalary = bcadd($basicPay, $allowances, 2);
    $netSalary = bcsub($netSalary, $deductions, 2);
    
    // تفصيل الأيام التي عمل فيها الموظف (للعرض)
    $workingDays = \App\Models\StaffAttendance::where('staff_id', $staffId)
        ->whereBetween('attendance_date', [$startDate, $endDate])
        ->whereIn('status', ['present', 'late', 'overtime'])
        ->whereNotNull('hours_worked')
        ->selectRaw('attendance_date, SUM(hours_worked) as daily_hours')
        ->groupBy('attendance_date')
        ->orderBy('attendance_date')
        ->get()
        ->map(function($day) {
            return [
                'date' => $day->attendance_date,
                'hours' => round($day->daily_hours, 2)
            ];
        });

    return [
        'hours_worked' => $actualHours,
        'overtime_hours' => $overtimeHours,
        'basic_pay' => round($basicPay, 2),
        'allowances' => round($allowances, 2),
        'deductions' => round($deductions, 2),
        'net_salary' => round(max(0, $netSalary), 2),
        'period_start' => $startDate,
        'period_end' => $endDate,
        'hourly_rate' => $this->hourly_rate ?? 0,
        'working_days_details' => $workingDays,
        // ✅ إضافة بيانات للتصحيح (احذفها بعد التأكد)
        'debug' => [
            'staff_id' => $staffId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_frequency' => $this->payment_frequency,
            'records_found' => \App\Models\StaffAttendance::where('staff_id', $staffId)
                ->whereBetween('attendance_date', [$startDate, $endDate])
                ->count(),
        ],
    ];
}

    /**
     * حساب الراتب للأنظمة الأخرى (غير الساعي)
     */
    private function calculateBasicPayForOtherFrequencies(float $actualHours): float
    {
        return match($this->payment_frequency) {
            'daily' => $this->calculateDailyPay($actualHours),
            'weekly' => $this->calculateWeeklyPay($actualHours),
            'monthly' => $this->calculateMonthlyPay($actualHours),
            default => 0.00,
        };
    }

    private function calculateDailyPay(float $actualHours): float
    {
        $dailyRate = $this->basic_salary ?? 0;
        $expectedHoursPerDay = $this->expected_days_per_period ?? 8;
        $actualDays = $actualHours / $expectedHoursPerDay;
        return bcmul($actualDays, $dailyRate, 2);
    }

    private function calculateWeeklyPay(float $actualHours): float
    {
        $weeklyRate = $this->basic_salary ?? 0;
        $expectedHoursPerWeek = ($this->expected_days_per_period ?? 6) * 8;
        $completionRate = $actualHours / $expectedHoursPerWeek;
        return bcmul($completionRate, $weeklyRate, 2);
    }

    private function calculateMonthlyPay(float $actualHours): float
    {
        $monthlyRate = $this->basic_salary ?? 0;
        $expectedHoursPerMonth = ($this->expected_days_per_period ?? 30) * 8;
        $completionRate = $actualHours / $expectedHoursPerMonth;
        return bcmul($completionRate, $monthlyRate, 2);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByFrequency($query, $frequency)
    {
        return $query->where('payment_frequency', $frequency);
    }
}