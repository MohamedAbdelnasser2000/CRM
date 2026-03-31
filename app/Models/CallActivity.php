<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CallActivity extends Model
{
    protected $table = 'call_activities';

    protected $fillable = [
        'lead_id',
        'admin_id',
        'call_record_id',
        'activity_type',
        'subject',
        'description',
        'attachment_url',
        'scheduled_at',
        'status',
        'assigned_script_id', 
        'priority',          
        'reminder_sent',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    // العلاقات
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'uuid');
    }

    public function callRecord()
    {
        return $this->belongsTo(CallRecord::class, 'call_record_id');
    }

    // Scopes
    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId);
    }

    public function scopeByAdmin($query, $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('activity_type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeScheduled($query)
    {
        return $query->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '>=', now());
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'pending')
                    ->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '<', now());
    }

    // Accessors
    public function getTypeLabelAttribute()
    {
        $types = [
            'call' => __('مكالمة'),
            'whatsapp' => __('واتساب'),
            'email' => __('بريد إلكتروني'),
            'meeting' => __('اجتماع'),
            'note' => __('ملاحظة'),
        ];

        return $types[$this->activity_type] ?? $this->activity_type;
    }

    public function getTypeIconAttribute()
    {
        $icons = [
            'call' => '<i class="fas fa-phone"></i>',
            'whatsapp' => '<i class="fab fa-whatsapp"></i>',
            'email' => '<i class="fas fa-envelope"></i>',
            'meeting' => '<i class="fas fa-users"></i>',
            'note' => '<i class="fas fa-sticky-note"></i>',
        ];

        return $icons[$this->activity_type] ?? '<i class="fas fa-question"></i>';
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'call' => '<span class="badge bg-primary">مكالمة</span>',
            'whatsapp' => '<span class="badge bg-success">واتساب</span>',
            'email' => '<span class="badge bg-info">بريد</span>',
            'meeting' => '<span class="badge bg-warning">اجتماع</span>',
            'note' => '<span class="badge bg-secondary">ملاحظة</span>',
        ];

        return $badges[$this->activity_type] ?? '<span class="badge bg-light">أخرى</span>';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'completed' => '<span class="badge bg-success">مكتمل</span>',
            'pending' => '<span class="badge bg-warning">معلق</span>',
            'cancelled' => '<span class="badge bg-danger">ملغى</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-light">غير معروف</span>';
    }

    // Methods
    public function markAsCompleted()
    {
        $this->update(['status' => 'completed']);
    }

    public function markAsCancelled()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function isOverdue()
    {
        return $this->status === 'pending' 
            && $this->scheduled_at 
            && $this->scheduled_at->isPast();
    }
}