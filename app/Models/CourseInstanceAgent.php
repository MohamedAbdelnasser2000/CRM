<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class CourseInstanceAgent extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'course_instance_agents';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'agent_id',
        'course_instance_id',
        'assigned_at',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'assigned_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    // ==================== العلاقات ====================

    /**
     ✅ العلاقة مع المسؤول (المشرف/الوكيل)
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    /**
     ✅ العلاقة مع نسخة الكورس
     */
    public function courseInstance(): BelongsTo
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id');
    }

    // ==================== Scopes ====================

    /**
     ✅ Scope: جلب التعيينات النشطة فقط
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     ✅ Scope: جلب التعيينات غير النشطة
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     ✅ Scope: فلترة حسب المشرف
     */
    public function scopeByAgent(Builder $query, string $agentId): Builder
    {
        return $query->where('agent_id', $agentId);
    }

    /**
     ✅ Scope: فلترة حسب نسخة الكورس
     */
    public function scopeByCourseInstance(Builder $query, string $courseInstanceId): Builder
    {
        return $query->where('course_instance_id', $courseInstanceId);
    }

    /**
     ✅ Scope: جلب تعين مشرف معين على كورس معين
     */
    public function scopeFindByAgentAndCourse(Builder $query, string $agentId, string $courseInstanceId): Builder
    {
        return $query->where('agent_id', $agentId)
                    ->where('course_instance_id', $courseInstanceId);
    }

    // ==================== Helper Methods ====================

    /**
     ✅ التحقق مما إذا كان التعيين نشطًا
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     ✅ تعطيل التعيين
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     ✅ تفعيل التعيين
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     ✅ الحصول على تاريخ التعيين بصيغة مقروءة
     */
    public function getAssignedAtFormattedAttribute(): string
    {
        return $this->assigned_at?->translatedFormat('d F Y H:i') ?? '-';
    }

    /**
     ✅ التحقق مما إذا كان المشرف معين على هذا الكورس حاليًا
     */
    public static function isAgentAssignedToCourse(string $agentId, string $courseInstanceId): bool
    {
        return static::where('agent_id', $agentId)
                    ->where('course_instance_id', $courseInstanceId)
                    ->where('is_active', true)
                    ->exists();
    }

    /**
     ✅ جلب جميع الكورسات المعين عليها مشرف معين
     */
    public static function getCourseInstancesForAgent(string $agentId, bool $activeOnly = true)
    {
        $query = static::where('agent_id', $agentId);
        
        if ($activeOnly) {
            $query->where('is_active', true);
        }
        
        return $query->with('courseInstance.course')
                    ->get()
                    ->pluck('courseInstance');
    }

    /**
     ✅ جلب جميع المشرفين المعينين على كورس معين
     */
    public static function getAgentsForCourseInstance(string $courseInstanceId, bool $activeOnly = true)
    {
        $query = static::where('course_instance_id', $courseInstanceId);
        
        if ($activeOnly) {
            $query->where('is_active', true);
        }
        
        return $query->with('agent')
                    ->get()
                    ->pluck('agent');
    }
}