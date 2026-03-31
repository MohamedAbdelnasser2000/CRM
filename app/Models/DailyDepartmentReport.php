<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyDepartmentReport extends Model
{
    /**
     * الجدول المرتبط.
     */
    protected $table = 'daily_department_reports';

    /**
     * الحقول القابلة للتعبئة.
     */
    protected $fillable = [
        'department_id',
        'report_date',
        'employee_count',
        'average_age',
        'total_monthly_salary',
        'average_monthly_salary',
    ];

    /**
     * Casting لأنواع البيانات.
     */
    protected $casts = [
        'report_date' => 'date',
        'employee_count' => 'integer',
        'average_age' => 'decimal:2',
        'total_monthly_salary' => 'decimal:2',
        'average_monthly_salary' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقة مع القسم.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    /**
     * Scope: تقارير لقسم محدد.
     */
    public function scopeForDepartment($query, string $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope: تقارير في نطاق زمني.
     */
    public function scopeBetweenDates($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('report_date', [$startDate, $endDate]);
    }

    /**
     * Scope: آخر تقرير لكل قسم.
     */
    public function scopeLatestPerDepartment($query)
    {
        return $query->whereIn('id', function ($sub) {
            $sub->select(DB::raw('MAX(id)'))
                ->from('daily_department_reports')
                ->groupBy('department_id');
        });
    }
}