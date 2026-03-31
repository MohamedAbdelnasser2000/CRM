<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StaffAttendance extends Model
{
    use SoftDeletes;

    protected $table = 'staff_attendance';

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'staff_id', 'attendance_date', 'check_in_time',
        'check_out_time', 'status', 'notes', 'hours_worked',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'hours_worked' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            
            // 🔄 حساب الساعات تلقائياً عند الإنشاء
            if ($model->check_in_time && $model->check_out_time) {
                $model->hours_worked = $model->calculateDailyHours();
            }
        });

        static::updating(function ($model) {
            // 🔄 إعادة حساب الساعات عند تحديث أوقات الحضور
            if ($model->isDirty('check_in_time') || $model->isDirty('check_out_time')) {
                $model->hours_worked = $model->calculateDailyHours();
            }
        });
    }

    // Relations
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    // Scopes
    public function scopeByDate($query, $date)
    {
        return $query->where('attendance_date', $date);
    }

    public function scopePresent($query) { return $query->where('status', 'present'); }
    public function scopeAbsent($query) { return $query->where('status', 'absent'); }
    public function scopeLate($query) { return $query->where('status', 'late'); }
    
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }

    // 🔹 حساب الساعات الفعلية لليوم الواحد
    public function calculateDailyHours(): float
    {
        if (!$this->check_in_time || !$this->check_out_time) {
            return 0.00;
        }

        $checkIn = Carbon::parse($this->check_in_time);
        $checkOut = Carbon::parse($this->check_out_time);

        // حساب الفرق بالدقائق
        $minutes = $checkIn->diffInMinutes($checkOut);
        
        // تحويل لساعات
        $hours = $minutes / 60;

        // خصم ساعة راحة إذا تجاوز 6 ساعات (اختياري حسب سياسة الشركة)
        if ($hours > 6) {
            $hours -= 1.0; // خصم ساعة راحة
        }

        return round($hours, 2);
    }

    // 🔹 حساب إجمالي الساعات في فترة معينة
    public static function calculateTotalHours(string $staffId, string $startDate, string $endDate): float
    {
        $totalHours = self::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->whereIn('status', ['present', 'late', 'overtime'])
            ->sum('hours_worked');

        return round($totalHours ?? 0, 2);
    }

    // 🔹 حساب إجمالي الساعات الإضافية
    public static function calculateOvertimeHours(string $staffId, string $startDate, string $endDate): float
    {
        $overtimeHours = self::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->where('status', 'overtime')
            ->sum('hours_worked');

        return round($overtimeHours ?? 0, 2);
    }

    // 🔹 جلب تفاصيل الأيام التي عمل فيها الموظف
    public static function getWorkingDaysDetails(string $staffId, string $startDate, string $endDate)
    {
        return self::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->whereIn('status', ['present', 'late', 'overtime'])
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
    }
}