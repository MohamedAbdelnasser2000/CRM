<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TransferredFund extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'from_wallet_id',
        'to_wallet_id',
        'payer_id',
        'payer_type',
        'receiver_id',
        'payment_id',       

        'enrollment_id',
        'treasury_entry_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_reference',
        'transaction_id',
        'receipt_image',
        'receipt_image_path',
        'receipt_mime_type',
        'receipt_size',
        'status',
        'entered_treasury',
        'treasury_confirmed_at',
        'treasury_notes',
        'transferred_at',
        'notes',
        'transfer_notes',
        'meta_data',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entered_treasury' => 'boolean',
        'treasury_confirmed_at' => 'datetime',
        'transferred_at' => 'datetime',
        'meta_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ==================== العلاقات ====================

    /**
     * المحفظة المصدر (خرج منها المال)
     */
    public function fromWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'from_wallet_id', 'id');
    }

    /**
     * المحفظة الوجهة (دخل إليها المال)
     */
    public function toWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'to_wallet_id', 'id');
    }

    /**
     * جهة الدفع (طالب أو Lead) - علاقة مرنة
     */
    public function payer(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * الموظف المنفذ للتحويل
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'receiver_id', 'uuid');
    }
 

    /**
     * الالتحاق المرتبط (إذا كان التحويل لسداد كورس)
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id', 'id');
    }

    /**
     * قيد الخزنة المرتبط
     */
    public function treasuryEntry(): BelongsTo
    {
        return $this->belongsTo(TreasuryEntry::class, 'treasury_entry_id', 'id');
    }

    /**
     * الموظف الذي أنشأ السجل
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    /**
     * الموظف الذي عدل السجل آخر مرة
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'updated_by', 'uuid');
    }

    // ==================== Scopes ====================

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeEnteredTreasury($query)
    {
        return $query->where('entered_treasury', true);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('transferred_at', [$from, $to]);
    }

    public function scopeByWallet($query, $walletId)
    {
        return $query->where(function($q) use ($walletId) {
            $q->where('from_wallet_id', $walletId)
              ->orWhere('to_wallet_id', $walletId);
        });
    }

    // ==================== Accessors ====================

    public function getReceiptUrlAttribute(): ?string
    {
        if ($this->receipt_image_path) {
            return asset('storage/' . $this->receipt_image_path);
        }
        return null;
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' ' . $this->currency;
    }

    public function getStatusBadgeAttribute(): array
    {
        $badges = [
            'pending' => ['class' => 'warning', 'label' => 'قيد الانتظار'],
            'completed' => ['class' => 'success', 'label' => 'مكتمل'],
            'cancelled' => ['class' => 'danger', 'label' => 'ملغي'],
            'refunded' => ['class' => 'info', 'label' => 'مرتجع'],
            'failed' => ['class' => 'dark', 'label' => 'فشل'],
        ];
        return $badges[$this->status] ?? ['class' => 'secondary', 'label' => $this->status];
    }

    // ==================== Helper Methods ====================

    /**
     * التحقق مما إذا كان التحويل مكتملاً
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * التحقق مما إذا كان التحويل دخل الخزنة
     */
    public function isEnteredTreasury(): bool
    {
        return $this->entered_treasury && $this->treasury_confirmed_at !== null;
    }

    /**
     * الحصول على مسار صورة الإيصال للتحميل
     */
    public function getReceiptDownloadPath(): ?string
    {
        return $this->receipt_image_path ? storage_path('app/public/' . $this->receipt_image_path) : null;
    }

    /**
     * تحديث حالة التحويل
     */
    public function updateStatus(string $newStatus, ?string $notes = null): bool
    {
        $validStatuses = ['pending', 'completed', 'cancelled', 'refunded', 'failed'];
        
        if (!in_array($newStatus, $validStatuses)) {
            return false;
        }

        $this->status = $newStatus;
        if ($notes) {
            $this->notes = $notes;
        }
        
        return $this->save();
    }

    /**
     * تأكيد دخول التحويل للخزنة
     */
    public function confirmTreasuryEntry(?string $treasuryNotes = null): bool
    {
        $this->entered_treasury = true;
        $this->treasury_confirmed_at = now();
        $this->treasury_notes = $treasuryNotes;
        $this->status = 'completed';
        
        return $this->save();
    }
    // ==================== ✅ العلاقات (العلاقات المفقودة) ====================

    /**
     * ✅ العلاقة مع القسط المدفوع (PaymentInstallment)
     */
    public function paymentInstallment()
    {
        return $this->belongsTo(PaymentInstallment::class, 'payment_id');
    }


    /**
     * ✅ العلاقة مع المسؤول الذي أنشأ التحويل
     */
    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

}