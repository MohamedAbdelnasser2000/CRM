<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
// ✅ أضف هذا السطر مع باقي الـ imports في الأعلى
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne, MorphToMany, MorphOne};
class Staff extends Model
{
    
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'first_name', 'last_name', 'email', 'phone', 'employee_number',
        'gender', 'position', 'avatar', 'hire_date', 'employment_type',
        'department_id',
        'has_system_access', 'admin_id', 'role_id'
    ];

    protected $casts = [
        'hire_date' => 'date',
        'has_system_access' => 'boolean',
    ];


    // Relations
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    } 

    public function adminAccount(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'uuid');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(\App\Models\StaffAttendance::class, 'staff_id', 'id');
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(\App\Models\LeaveBalance::class, 'staff_id', 'id');
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(\App\Models\LeaveRequest::class, 'staff_id', 'id');
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(\App\Models\AttendancePermission::class, 'staff_id', 'id');
    }

    public function overtime(): HasMany
    {
        return $this->hasMany(\App\Models\OvertimeRecord::class, 'staff_id', 'id');
    }

    public function qrTokens(): HasMany
    {
        return $this->hasMany(\App\Models\StaffQrToken::class, 'staff_id', 'id');
    }

            // Payroll Relations
            // ✅ العلاقة مع هيكل الراتب
        public function salaryStructure(): HasOne
        {
            return $this->hasOne(\App\Models\SalaryStructure::class, 'staff_id', 'id')
                        ->withTrashed() // ✅ مهم: يشمل السجلات المحذوفة نرمياً
                        ->latestOfMany(); // ✅ لو فيه أكتر من هيكل، يجيب الأحدث
        } 

    public function payslips(): HasMany
    {
        return $this->hasMany(\App\Models\Payslip::class, 'staff_id', 'id');
    }
    // في ملف app/Models/Staff.php - أضف هذه الدالة

/**
 * ✅ العلاقة: تعيينات سياسات الحضور للموظف
 * بما أن policy_assignments لا تحتوي assignable_type، نستخدم hasOne بسيط
 */
public function policyAssignment()
{
    return $this->hasOne(PolicyAssignment::class, 'assignable_id', 'id');
}

/**
 * ✅ العلاقة: جميع تعيينات السياسات (للمرونة المستقبلية)
 */
public function policyAssignments()
{
    return $this->hasMany(PolicyAssignment::class, 'assignable_id', 'id');
}

/**
 * ✅ دالة مساعدة: جلب سياسة الحضور المطبقة على هذا الموظف
 * الأولوية: تعيين شخصي ← سياسة القسم ← السياسة الافتراضية
 */
public function getAttendancePolicy()
{
    // 1. سياسة شخصية (عبر جدول policy_assignments)
    $personalAssignment = PolicyAssignment::where('assignable_id', $this->id)->first();
    
    if ($personalAssignment && $personalAssignment->policy) {
        return $personalAssignment->policy;
    }
    
    // 2. سياسة القسم (إذا كان الموظف تابع لقسم)
    if ($this->department_id) {
        $deptAssignment = PolicyAssignment::where('assignable_id', $this->department_id)
            ->whereHas('policy', function($q) {
                $q->where('applies_to', 'department'); // اختياري: إذا كان عندك حقل يميز سياسة القسم
            })->first();
        
        if ($deptAssignment && $deptAssignment->policy) {
            return $deptAssignment->policy;
        }
    }
    
    // 3. السياسة الافتراضية
    return AttendancePolicy::where('is_default', true)->first();
}

    public function deductions(): HasMany
    {
        return $this->hasMany(\App\Models\SalaryDeduction::class, 'staff_id', 'id');
    }

    public function bonuses(): HasMany
    {
        return $this->hasMany(\App\Models\SalaryBonus::class, 'staff_id', 'id');
    }

    public function policies(): MorphToMany
    {
        return $this->morphToMany(
            \App\Models\AttendancePolicy::class,
            'assignable',
            'policy_assignments',
            'assignable_id',
            'policy_id'
        );
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeWithSystemAccess($query)
    {
        return $query->where('has_system_access', true);
    }
/**
 * ✅ الحصول على الاسم الكامل (عربي)
 */
public function getNameAttribute(): string
{
    return trim("{$this->first_name} {$this->last_name}");
}

/**
 * ✅ الحصول على الاسم الكامل (إنجليزي) - إذا كان موجوداً
 */
public function getNameEnAttribute(): string
{
    // إذا كان لديك first_name_en و last_name_en في الجدول
    if (property_exists($this, 'first_name_en') && property_exists($this, 'last_name_en')) {
        return trim("{$this->first_name_en} {$this->last_name_en}");
    }
    // fallback للاسم العربي إذا لم يوجد إنجليزي
    return $this->name;
}

/**
 * ✅ إضافة name و name_en للـ JSON output تلقائيًا
 */
protected $appends = ['name', 'name_en']; 
    /**
     * تسجيلات العمل الإضافي
     */


    public function overtimeRecords(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class, 'staff_id', 'id');
    }
 
    // في Staff.php
    public function attendancePolicyAssignment()
    {
        return $this->morphOne(PolicyAssignment::class, 'assignable');
    }

    public function taughtCourseInstances(): HasMany
    {
        return $this->hasMany(CourseInstance::class, 'instructor_id', 'id');
    }

    public function courseInstances(): HasMany
    {
        return $this->hasMany(CourseInstance::class, 'instructor_id', 'id');
    }
    
    public function getOrCreateLeaveBalance($leaveTypeId)
    {
        $year = now()->year;
        
        // التحقق من وجود نوع الإجازة
        $leaveType = LeaveType::find($leaveTypeId);
        if (!$leaveType) {
            throw new \InvalidArgumentException('Invalid leave type ID');
        }

        return $this->leaveBalances()->firstOrCreate(
            [
                'leave_type_id' => $leaveTypeId,
                'for_year' => $year,
            ],
            [
                'total_allocated' => $leaveType->default_days ?? 0,
                'used' => 0,
            ]
        );
    }

    // توليد UUID ورقم وظيفي تلقائي
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            if (empty($model->employee_number)) {
                $model->employee_number = 'EMP-' . now()->format('ym') . '-' . strtoupper(Str::random(4));
            }
        });
    }
    // في Staff.php

    public function activeLeaveBalances()
    {
        return $this->hasMany(LeaveBalance::class, 'staff_id', 'id')
                    ->where('for_year', now()->year)
                    ->whereRaw('total_allocated - used > 0');
    }
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function qrToken()
    {
        return $this->hasOne(StaffQrToken::class, 'staff_id', 'id');
    }
    // ==================== ✅ Scopes للاستعلامات الآمنة ====================

/**
 * ✅ Scope لاختيار الاسم الكامل بشكل صحيح
 * الاستخدام: Staff::withFullName()->get();
 */
public function scopeWithFullName($query)
{
    return $query->selectRaw("
        id,
        CONCAT(first_name, ' ', last_name) as name,
        CONCAT(COALESCE(first_name_en, ''), ' ', COALESCE(last_name_en, '')) as name_en,
        email, phone, position, department_id, avatar, hire_date,
        created_at, updated_at, deleted_at
    ");
}

/**
 * ✅ Scope للبحث باسم الموظف (عربي أو إنجليزي)
 * الاستخدام: Staff::searchByName('محمد')->get();
 */
public function scopeSearchByName($query, $searchTerm)
{
    return $query->where(function($q) use ($searchTerm) {
        $q->where('first_name', 'LIKE', "%{$searchTerm}%")
          ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
          ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"])
          ->orWhere('email', 'LIKE', "%{$searchTerm}%")
          ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
    });
}
}