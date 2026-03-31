<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'staff_id', 'leave_type_id', 'start_date', 'end_date',
        'total_days', 'status', 'workflow_status', 'reason', 'attachments',
        'approved_by', 'approved_at', 'department_reviewed_by', 
        'department_reviewed_at', 'department_notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_days' => 'integer',
        'approved_at' => 'datetime',
        'department_reviewed_at' => 'datetime',
    ];

    // ═══════════════════════════════════════════════════════════
    // 🔹 العلاقات
    // ═══════════════════════════════════════════════════════════

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'uuid');
    }

    public function departmentReviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'department_reviewed_by', 'uuid');
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 Accessors & Helpers
    // ═══════════════════════════════════════════════════════════

    public function getStatusLabelAttribute(): string
    {
        $map = [
            'pending' => ['ar' => 'قيد الانتظار', 'en' => 'Pending'],
            'approved' => ['ar' => 'موافقة', 'en' => 'Approved'],
            'rejected' => ['ar' => 'مرفوض', 'en' => 'Rejected'],
            'cancelled' => ['ar' => 'ملغى', 'en' => 'Cancelled'],
        ];
        $locale = app()->getLocale();
        return $map[$this->status][$locale] ?? $this->status;
    }

    public function getWorkflowStatusLabelAttribute(): string
    {
        $map = [
            'pending_department' => ['ar' => 'بانتظار مراجعة القسم', 'en' => 'Pending Department Review'],
            'pending_hr' => ['ar' => 'بانتظار مراجعة الموارد البشرية', 'en' => 'Pending HR Review'],
            'approved' => ['ar' => 'معتمد نهائياً', 'en' => 'Fully Approved'],
            'rejected' => ['ar' => 'مرفوض', 'en' => 'Rejected'],
        ];
        $locale = app()->getLocale();
        return $map[$this->workflow_status][$locale] ?? $this->workflow_status;
    }

    public function canBeReviewedByDepartment(Admin $admin): bool
    {
        return $admin->hasPermission('review_leave_request') && 
               $this->staff->department_id && 
               $this->staff->department->head_id === $admin->uuid;
    }

    public function canBeApprovedByHR(Admin $admin): bool
    {
        return $admin->hasPermission('approve_leave_request');
    }

    public function isPendingDepartment(): bool
    {
        return $this->workflow_status === 'pending_department';
    }

    public function isPendingHR(): bool
    {
        return $this->workflow_status === 'pending_hr';
    }

    public function isFullyApproved(): bool
    {
        return $this->workflow_status === 'approved' && $this->status === 'approved';
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 Scopes للاستعلامات
    // ═══════════════════════════════════════════════════════════

    public function scopePendingDepartment($query)
    {
        return $query->where('workflow_status', 'pending_department');
    }

    public function scopePendingHR($query)
    {
        return $query->where('workflow_status', 'pending_hr');
    }

    public function scopePending($query)
    {
        return $query->whereIn('workflow_status', ['pending_department', 'pending_hr']);
    }

    public function scopeApproved($query)
    {
        return $query->where('workflow_status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('workflow_status', 'rejected');
    }

    public function scopeForYear($query, $year)
    {
        return $query->whereYear('start_date', $year);
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 Boot: توليد UUID وحساب الأيام
    // ═══════════════════════════════════════════════════════════

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Str::uuid();
            }
            if ($model->start_date && $model->end_date) {
                $model->total_days = $model->start_date->diffInDays($model->end_date) + 1;
            }
            $model->workflow_status = $model->workflow_status ?? 'pending_department';
            $model->status = $model->status ?? 'pending';
        });
    }
}