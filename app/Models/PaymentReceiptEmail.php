<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PaymentReceiptEmail extends Model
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
        'recipient_email',
        'subject',
        'message_body',
        'template_used',
        'receipt_amount',
        'receipt_number',
        'status',
        'sent_at',
        'delivered_at',
        'opened_at',
        'error_message',
        'message_id',
        'sent_by',
        'meta_data',
        'admin_notes',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
        'receipt_amount' => 'decimal:2',
        'meta_data' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            if (empty($model->receipt_number)) {
                $model->receipt_number = 'RCPT-' . strtoupper(Str::random(8)) . '-' . now()->format('Ymd');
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

    // ==================== Scopes ====================

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeByInstallment($query, $installmentId)
    {
        return $query->where('installment_id', $installmentId);
    }

    public function scopeBySender($query, $senderId)
    {
        return $query->where('sent_by', $senderId);
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // ==================== Helper Methods ====================

    public function getStatusBadge(): array
    {
        $badges = [
            'sent' => ['class' => 'bg-info', 'label' => __('تم الإرسال')],
            'delivered' => ['class' => 'bg-success', 'label' => __('تم التسليم')],
            'opened' => ['class' => 'bg-primary', 'label' => __('تم الفتح')],
            'failed' => ['class' => 'bg-danger', 'label' => __('فشل')],
            'bounced' => ['class' => 'bg-secondary', 'label' => __('مرتد')],
        ];
        return $badges[$this->status] ?? $badges['sent'];
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->receipt_amount, 2) . ' ج.م';
    }
}