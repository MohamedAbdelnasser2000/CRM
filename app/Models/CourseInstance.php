<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class CourseInstance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'instructor_id',
        'room_id',
        'start_date',
        'end_date',
        'price',
        'discounted_price',
        'delivery_mode',
        'enrolled_count',
        'max_students',
        'min_students',
        'status',
        'is_featured',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'enrolled_count' => 'integer',
        'max_students' => 'integer',
        'min_students' => 'integer',
        'price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    // ==================== العلاقات (Relationships) ====================

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'instructor_id', 'id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class, 'course_instance_id', 'id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_instance_id', 'id');
    }
    public function lectureTrackings()
    {
        return $this->hasManyThrough(
            LectureStudentTracking::class,  // النموذج النهائي
            Lecture::class,                  // النموذج الوسيط
            'course_instance_id',           // foreign key في جدول lectures
            'lecture_id',                   // foreign key في جدول lecture_student_tracking
            'id',                           // local key في جدول course_instances
            'id'                            // local key في جدول lectures
        );
    }
    public function callScripts(): BelongsToMany
    {
        return $this->belongsToMany(
            CallScript::class,
            'call_script_course_instance',
            'course_instance_id',
            'call_script_id'
        )->withPivot('assigned_by', 'assigned_at');
    }

    public function stages(): BelongsToMany
    {
        return $this->belongsToMany(
            ProgramStage::class,
            'course_instance_stages',
            'course_instance_id',
            'program_stage_id'
        )
        ->withPivot([
            'id', 
            'order', 
            'instructor_id',
            'duration_hours',
            'scheduled_start_date', 
            'scheduled_end_date',
            'actual_start_date',
            'actual_end_date',
            'status',
            'notes',
            'completion_percentage'
        ])
        ->withTimestamps()
        ->orderBy('order');
    }

    public function staffMembers(): BelongsToMany
    {
        return $this->belongsToMany(
            Staff::class,
            'course_instance_staff',
            'course_instance_id',
            'staff_id'
        )
        ->withPivot([
            'id',
            'role',
            'total_hours'
        ])
        ->withTimestamps();
    }

    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(
            Admin::class, 
            'course_instance_agents', 
            'course_instance_id', 
            'agent_id'
        )->withPivot('assigned_at', 'is_active')
        ->wherePivot('is_active', true);
    }

    // ==================== Accessors ====================

    public function getMainInstructorAttribute()
    {
        return $this->staffMembers()
            ->wherePivot('role', 'main_instructor')
            ->first();
    }

    public function getAssistantInstructorsAttribute()
    {
        return $this->staffMembers()
            ->wherePivot('role', 'assistant')
            ->get();
    }

    public function getSupervisorsAttribute()
    {
        return $this->staffMembers()
            ->wherePivot('role', 'supervisor')
            ->get();
    }

    public function getFinalPriceAttribute()
    {
        return $this->discounted_price ?? $this->price;
    }

    public function getDurationDaysAttribute()
    {
        if ($this->start_date && $this->end_date) {
            return $this->start_date->diffInDays($this->end_date) + 1;
        }
        return 0;
    }

    public function getStudentsCountAttribute()
    {
        return $this->enrollments->count();
    }

    public function getActiveStudentsCountAttribute()
    {
        return $this->enrollments()->where('enrollment_status', 'active')->count();
    }

    public function getHasAvailableSeatsAttribute()
    {
        if (!$this->max_students) {
            return true;
        }
        return $this->enrolled_count < $this->max_students;
    }

    // ==================== Scopes ====================

    public function notStartedStages()
    {
        return $this->stages()->wherePivot('status', 'not_started');
    }

    public function inProgressStages()
    {
        return $this->stages()->wherePivot('status', 'in_progress');
    }

    public function completedStages()
    {
        return $this->stages()->wherePivot('status', 'completed');
    }

    public function delayedStages()
    {
        return $this->stages()->wherePivot('status', 'delayed');
    }

    public function currentStage()
    {
        return $this->stages()
            ->wherePivot('status', 'in_progress')
            ->first();
    }

    public function isAllStagesCompleted(): bool
    {
        $total = $this->stages()->count();
        $completed = $this->completedStages()->count();
        
        return $total > 0 && $total === $completed;
    }

    public function getCompletionPercentage(): int
    {
        $total = $this->stages()->count();
        
        if ($total === 0) {
            return 0;
        }
        
        $completed = $this->completedStages()->count();
        
        return round(($completed / $total) * 100);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', today());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', today())
                    ->where('end_date', '>=', today());
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'open')
                    ->whereColumn('enrolled_count', '<', 'max_students');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['open', 'full', 'in_progress']);
    }

    public function scopeAssignedToAgent($query, $agentId)
    {
        return $query->whereHas('agents', function($q) use ($agentId) {
            $q->where('admins.uuid', $agentId)
              ->wherePivot('is_active', true);
        });
    }

    // ==================== وظائف إدارة البرامج ====================
    
    public function addStage($stageId, array $pivotData = [])
    {
        if (!isset($pivotData['scheduled_start_date']) || !isset($pivotData['scheduled_end_date'])) {
            throw new \InvalidArgumentException(
                'يجب توفير scheduled_start_date و scheduled_end_date لإضافة البرنامج'
            );
        }

        $defaultPivotData = [
            'id' => Str::uuid()->toString(),
            'order' => $pivotData['order'] ?? ($this->stages()->count() + 1),
            'status' => $pivotData['status'] ?? 'not_started',
            'scheduled_start_date' => $pivotData['scheduled_start_date'],
            'scheduled_end_date' => $pivotData['scheduled_end_date'],
        ];

        unset($pivotData['order'], $pivotData['status'], 
              $pivotData['scheduled_start_date'], $pivotData['scheduled_end_date']);

        return $this->stages()->attach($stageId, array_merge($defaultPivotData, $pivotData));
    }

    public function updateStage($stageId, array $pivotData)
    {
        return $this->stages()->updateExistingPivot($stageId, $pivotData);
    }

    public function removeStage($stageId)
    {
        return $this->stages()->detach($stageId);
    }

    public function reorderStages(array $stageIds)
    {
        foreach ($stageIds as $order => $stageId) {
            $this->stages()->updateExistingPivot($stageId, ['order' => $order + 1]);
        }
    }

    public function startStage($stageId)
    {
        $this->stages()->updateExistingPivot($stageId, [
            'status' => 'in_progress',
            'actual_start_date' => now()->toDateString(),
        ]);
    }

    public function completeStage($stageId)
    {
        $this->stages()->updateExistingPivot($stageId, [
            'status' => 'completed',
            'actual_end_date' => now()->toDateString(),
        ]);
    }

    public function markStageAsDelayed($stageId)
    {
        $this->stages()->updateExistingPivot($stageId, ['status' => 'delayed']);
    }

    public function resetStage($stageId)
    {
        $this->stages()->updateExistingPivot($stageId, [
            'status' => 'not_started',
            'actual_start_date' => null,
            'actual_end_date' => null,
            'completion_percentage' => 0.00,
        ]);
    }

    public function addStaffMember($staffId, array $pivotData = [])
    {
        $defaultData = [
            'id' => Str::uuid()->toString(),
            'role' => 'assistant',
            'total_hours' => 0.00,
        ];

        return $this->staffMembers()->attach($staffId, array_merge($defaultData, $pivotData));
    }

    public function removeStaffMember($staffId)
    {
        return $this->staffMembers()->detach($staffId);
    }

    public function addMultipleStages(array $stageIds)
    {
        foreach ($stageIds as $stageId) {
            $this->addStage($stageId);
        }
        return true;
    }
    public function calculateStudentCompletionPercentage($studentId)
    {
        // جلب جميع تتبعات الطالب في محاضرات هذه الدورة
        $trackings = $this->lectureTrackings()
            ->where('student_id', $studentId)
            ->whereNotNull('assignment_grade')  // فقط الواجبات التي لها درجات
            ->get();

        $totalAssignments = $trackings->count();
        
        if ($totalAssignments === 0) {
            return [
                'completion_percentage' => 0,
                'total_assignments' => 0,
                'submitted_assignments' => 0,
                'average_grade' => null,
                'max_possible_grade' => 100,
            ];
        }

        // حساب متوسط الدرجات
        $totalGrade = $trackings->sum('assignment_grade');
        $averageGrade = round($totalGrade / $totalAssignments, 2);

        // حساب نسبة التسليم (الواجبات المسلمة من إجمالي الواجبات المتوقعة)
        $expectedAssignments = $this->lectures()->count(); // إجمالي المحاضرات = إجمالي الواجبات المتوقعة
        $submittedAssignments = $trackings->whereNotNull('submitted_at')->count();
        
        // نسبة الإنجاز = متوسط الدرجات × نسبة التسليم (وزن متساوي)
        $submissionRate = $expectedAssignments > 0 ? ($submittedAssignments / $expectedAssignments) : 0;
        $completionPercentage = round(($averageGrade * 0.7) + ($submissionRate * 100 * 0.3), 2);

        return [
            'completion_percentage' => min(100, $completionPercentage), // لا يتجاوز 100%
            'total_assignments' => $totalAssignments,
            'submitted_assignments' => $submittedAssignments,
            'average_grade' => $averageGrade,
            'max_possible_grade' => 100,
            'submission_rate' => round($submissionRate * 100, 2),
        ];
    }
    // في ملف: App/Models/CourseInstance.php

    /**
     * ✅ حساب نسبة الإنجاز بناءً على متوسط الدرجات فقط
     */
    public function getStudentGradePercentage($studentId)
    {
        $averageGrade = $this->lectureTrackings()
            ->where('student_id', $studentId)
            ->whereNotNull('assignment_grade')
            ->avg('assignment_grade');

        return $averageGrade !== null ? round($averageGrade, 2) : 0;
    }
    // في ملف: App/Models/CourseInstance.php

/**
 * ✅ حساب إجمالي ساعات الدورة من المحاضرات
 */
public function getTotalHoursAttribute()
{
    if ($this->relationLoaded('lectures')) {
        return $this->lectures->sum('duration_hours'); // أو 'duration'
    }
    
    return $this->lectures()->sum('duration_hours');
}
    // ==================== Boot ====================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }
}