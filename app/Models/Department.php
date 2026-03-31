<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Department extends Model
{ 
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', // ← تأكد من وجوده
        'parent_id',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'head_id',
        'created_by',
        'updated_by',
        'employee_count',
        'budget_allocated',
        'budget_spent',
        'objectives',
        'established_at',
        'review_cycle_start',
        'review_cycle_end',
        'is_active',
        'is_visible_in_org_chart',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_visible_in_org_chart' => 'boolean',
        'employee_count' => 'integer',
        'budget_allocated' => 'decimal:2',
        'budget_spent' => 'decimal:2',
        'objectives' => 'array',
        'established_at' => 'date',
        'review_cycle_start' => 'date',
        'review_cycle_end' => 'date',
        'deleted_at' => 'datetime',
    ];

    // 👇 إضافة هذه الدالة
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    // Relations
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id', 'id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id', 'id');
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'head_id', 'uuid');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'updated_by', 'uuid');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class, 'department_id', 'id');
    }

    public function dailyReports(): HasMany
    {
        return $this->hasMany(\App\Models\Reports\DailyDepartmentReport::class, 'department_id', 'id');
    }

    public function policies(): MorphToMany
    {
        return $this->morphToMany(
            \App\Models\Attendance\AttendancePolicy::class,
            'assignable',
            'policy_assignments',
            'assignable_id',
            'policy_id'
        );
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVisibleInOrgChart($query)
    {
        return $query->where('is_visible_in_org_chart', true);
    }

    // Accessors
    public function getFullNameAttribute(): array
    {
        return ['en' => $this->name_en, 'ar' => $this->name_ar];
    }

    public function getBudgetRemainingAttribute(): float
    {
        return bcsub($this->budget_allocated, $this->budget_spent, 2);
    }
    // العلاقات

    public function DailyDepartmentReport(): HasMany
    {
        return $this->hasMany(DailyDepartmentReport::class, 'department_id', 'id');
    }
    

    // ثنائي اللغة
    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_en;
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }

    // في Department.php
    public function attendancePolicyAssignment()
    {
        return $this->morphOne(PolicyAssignment::class, 'assignable');
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeByParent($query, $parentId)
    {
        return $query->where('parent_id', $parentId);
    }
    // في Department.php
    public function getTotalEmployeeCount()
    {
        $count = $this->staff()->count();
        
        foreach ($this->children as $child) {
            $count += $child->getTotalEmployeeCount();
        }
        
        return $count;
    }

    /**
     * تحديث عداد الموظفين تلقائيًا (اختياري - إذا كنت تحتاجه)
     */
    public function updateEmployeeCount()
    {
        // حساب عدد الموظفين الحاليين في هذا القسم
        $directCount = $this->staff()->count();
        
        // حساب العدد الإجمالي بما فيهم الأقسام الفرعية
        $totalCount = $directCount;
        foreach ($this->children as $child) {
            $totalCount += $child->getTotalEmployeeCount();
        }
        
        $this->update(['employee_count' => $directCount]);
        
        return $totalCount;
    }
    // في نموذج Department.php
    public function validateBudgetAllocation($budgetAllocated)
    {
        // إذا كان قسمًا رئيسيًا، لا يوجد قيود إضافية
        if (is_null($this->parent_id)) {
            return true;
        }
        
        // إذا كان قسمًا فرعيًا، التحقق من ميزانية القسم الرئيسي
        $parent = $this->parent;
        if (!$parent) {
            return false;
        }
        
        // التحقق من أن الميزانية لا تتجاوز ميزانية القسم الرئيسي
        if ($budgetAllocated > $parent->budget_allocated) {
            return false;
        }
        
        // التحقق من أن المجموع الكلي لا يتجاوز ميزانية القسم الرئيسي
        $currentChildrenBudget = $parent->children()
            ->where('id', '!=', $this->id)
            ->sum('budget_allocated');
        
        if (($currentChildrenBudget + $budgetAllocated) > $parent->budget_allocated) {
            return false;
        }
        
        return true;
    }

    public function getParentBudget()
    {
        if (is_null($this->parent_id)) {
            return null;
        }
        return $this->parent->budget_allocated;
    }
}