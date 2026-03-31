<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScholarshipApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'scholarship_applications';

    protected $fillable = [
        'lead_id',
        'scholarship_program_id',
        'reason',
        'submitted_data',
        'status',
        'granted_percent',
        'rejection_reason',
        'approved_at',
        'interview_at',
        'reviewed_by',
    ];

    protected $casts = [
        'submitted_data' => 'array',
        'granted_percent' => 'decimal:2',
        'approved_at' => 'datetime',
        'interview_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ✅ العلاقات
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(ScholarshipProgram::class, 'scholarship_program_id');
    }

    public function reviewer(): BelongsTo
    {
        // عدّل حسب نوع المفتاح في جدول admins
        return $this->belongsTo(Admin::class, 'reviewed_by', 'uuid');
        // أو إذا كان admins يستخدم id():
        // return $this->belongsTo(Admin::class, 'reviewed_by');
    }

    // ✅ Accessors
    public function getStatusLabelAttribute(): string
    {
        $map = [
            'pending'             => ['ar' => 'قيد الانتظار', 'en' => 'Pending'],
            'approved'            => ['ar' => 'مقبول', 'en' => 'Approved'],
            'rejected'            => ['ar' => 'مرفوض', 'en' => 'Rejected'],
            'interview_scheduled' => ['ar' => 'مقابلة مقررة', 'en' => 'Interview Scheduled'],
            'documents_required'  => ['ar' => 'مطلوب مستندات', 'en' => 'Documents Required'],
        ];
        $labels = $map[$this->status] ?? ['ar' => $this->status, 'en' => $this->status];
        return $labels[app()->getLocale()] ?? $labels['en'];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'approved'            => 'bg-success',
            'rejected'            => 'bg-danger',
            'interview_scheduled' => 'bg-warning text-dark',
            'documents_required'  => 'bg-info text-dark',
            default               => 'bg-secondary',
        };
    }

    public function getIsApprovedAttribute(): bool
    {
        return $this->status === 'approved';
    }

    public function getIsRejectedAttribute(): bool
    {
        return $this->status === 'rejected';
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status === 'pending';
    }

    public function getDiscountLabelAttribute(): string
    {
        if (!$this->granted_percent) return __('No discount');
        return number_format($this->granted_percent, 2) . '%';
    }

    public function getSubmittedDataFormattedAttribute(): array
    {
        $data = $this->submitted_data ?? [];
        $formatted = [];
        
        if (isset($data['gpa'])) {
            $formatted['GPA'] = $data['gpa'] . '%';
        }
        if (isset($data['monthly_income'])) {
            $formatted['Monthly Income'] = number_format($data['monthly_income']) . ' EGP';
        }
        if (isset($data['family_members'])) {
            $formatted['Family Members'] = $data['family_members'];
        }
        
        return array_merge($formatted, $data);
    }

    // ✅ Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByProgram($query, $programId)
    {
        return $query->where('scholarship_program_id', $programId);
    }

    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId);
    }

    public function scopeNeedsReview($query)
    {
        return $query->whereIn('status', ['pending', 'documents_required']);
    }

    // ✅ Methods للتحكم في الحالة
    public function approve(float $grantedPercent = null, ?Admin $reviewer = null): bool
    {
        if ($this->is_approved) return false;
        
        $maxPercent = $this->program->getMaxGrantedPercent();
        $percent = $grantedPercent ?? $maxPercent;
        
        if ($percent > $maxPercent) {
            $percent = $maxPercent;
        }
        
        return $this->update([
            'status' => 'approved',
            'granted_percent' => $percent,
            'approved_at' => now(),
            'reviewed_by' => $reviewer?->uuid ?? $reviewer?->id ?? auth()->id(),
        ]);
    }

    public function reject(string $reason, ?Admin $reviewer = null): bool
    {
        if ($this->is_rejected) return false;
        
        return $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'reviewed_by' => $reviewer?->uuid ?? $reviewer?->id ?? auth()->id(),
        ]);
    }

    public function scheduleInterview(\DateTimeInterface $date, ?Admin $reviewer = null): bool
    {
        return $this->update([
            'status' => 'interview_scheduled',
            'interview_at' => $date,
            'reviewed_by' => $reviewer?->uuid ?? $reviewer?->id ?? auth()->id(),
        ]);
    }

    public function requireDocuments(?string $note = null): bool
    {
        return $this->update([
            'status' => 'documents_required',
            'rejection_reason' => $note,
        ]);
    }

    // ✅ Helper للتحقق من إمكانية التعديل
    public function canBeModified(): bool
    {
        return in_array($this->status, ['pending', 'documents_required']);
    }
}