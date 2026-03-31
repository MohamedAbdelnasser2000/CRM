<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PaymentReminder extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'student_id',
        'installment_id',
        'enrollment_id',
        'channel',
        'recipient_contact',
        'subject',
        'message',
        'template_used',
        'status',
        'sent_at',
        'delivered_at',
        'read_at',
        'error_message',
        'response_data',
        'message_id',
        'sent_by_type',
        'sent_by',
        'scheduled_by',
        'scheduled_for',
        'retry_count',
        'last_retry_at',
        'next_retry_at',
        'meta_data',
        'admin_notes',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
        'scheduled_for' => 'datetime',
        'last_retry_at' => 'datetime',
        'next_retry_at' => 'datetime',
        'meta_data' => 'array',
        'response_data' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    // ==================== العلاقات ====================

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(PaymentInstallment::class, 'installment_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'sent_by', 'uuid');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'scheduled_by', 'uuid');
    }

    // ==================== Scopes ====================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeScheduled($query)
    {
        return $query->whereNotNull('scheduled_for')
                    ->where('scheduled_for', '>', now())
                    ->where('status', 'pending');
    }

    public function scopeDueForSending($query)
    {
        return $query->where('status', 'pending')
                    ->where(function($q) {
                        $q->whereNull('scheduled_for')
                          ->orWhere('scheduled_for', '<=', now());
                    });
    }

    // ==================== Helper Methods ====================

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function canRetry(): bool
    {
        return $this->isFailed() && $this->retry_count < 3;
    }

    public function getStatusBadge(): array
    {
        $badges = [
            'pending' => ['class' => 'bg-warning text-dark', 'label' => __('في الانتظار')],
            'sent' => ['class' => 'bg-info', 'label' => __('تم الإرسال')],
            'delivered' => ['class' => 'bg-primary', 'label' => __('تم التسليم')],
            'read' => ['class' => 'bg-success', 'label' => __('مقروء')],
            'failed' => ['class' => 'bg-danger', 'label' => __('فشل')],
            'bounced' => ['class' => 'bg-secondary', 'label' => __('مرتد')],
            'blocked' => ['class' => 'bg-dark', 'label' => __('محظور')],
        ];
        return $badges[$this->status] ?? $badges['pending'];
    }

    public function getChannelIcon(): string
    {
        $icons = [
            'email' => 'fas fa-envelope',
            'whatsapp' => 'fab fa-whatsapp',
            'sms' => 'fas fa-sms',
            'in_app' => 'fas fa-bell',
        ];
        return $icons[$this->channel] ?? 'fas fa-bell';
    }

    public function getChannelLabel(): string
    {
        $labels = [
            'email' => __('البريد الإلكتروني'),
            'whatsapp' => __('واتساب'),
            'sms' => __('رسالة نصية'),
            'in_app' => __('إشعار داخلي'),
        ];
        return $labels[$this->channel] ?? $this->channel;
    }

    public function incrementRetry(): void
    {
        $this->increment('retry_count');
        $this->update([
            'last_retry_at' => now(),
            'next_retry_at' => now()->addMinutes(5 * $this->retry_count),
        ]);
    }

    public function markAsSent(?string $messageId = null): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'message_id' => $messageId,
        ]);
    }

    public function markAsDelivered(?array $responseData = null): void
    {
        $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
            'response_data' => $responseData,
        ]);
    }

    public function markAsRead(): void
    {
        $this->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }

    public function markAsFailed(string $errorMessage): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);
    }
}