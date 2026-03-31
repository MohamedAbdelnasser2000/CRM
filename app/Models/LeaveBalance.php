<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * السمات القابلة للتعبئة (لا تشمل 'id' لأنه يتم توليده تلقائيًا).
     */
    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'total_allocated',
        'used',
        'for_year',
    ];

    /**
     * تحويل أنواع البيانات.
     */
    protected $casts = [
        'total_allocated' => 'decimal:2',
        'used' => 'decimal:2',
        'for_year' => 'integer',
    ];

    /**
     * توليد UUID تلقائيًا عند الإنشاء.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'id'; // أو 'uuid' حسب جدولك
    }
    
    /**
     * حساب الرصيد المتبقي ديناميكيًا (لا يتم تخزينه في قاعدة البيانات).
     */
    public function getRemainingAttribute()
    {
        return $this->total_allocated - $this->used;
    }

    /**
     * العلاقة: الموظف المرتبط بهذا الرصيد.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    /**
     * العلاقة: نوع الإجازة المرتبط بهذا الرصيد.
     */
    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }

    /**
     * Scope: تصفية حسب سنة محددة.
     */
    public function scopeForYear($query, $year)
    {
        return $query->where('for_year', $year);
    }

    /**
     * Scope: تصفية للسنة الحالية.
     */
    public function scopeCurrentYear($query)
    {
        return $query->where('for_year', now()->year);
    }

    /**
     * Scope: عرض فقط الأرصدة التي بها رصيد متبقي.
     */
    public function scopeAvailable($query)
    {
        return $query->whereRaw('total_allocated - used > 0');
    }
}