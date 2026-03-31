<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name_ar',
        'name_en',
        'type',
        'account_number',
        'iban',
        'branch_name',
        'wallet_number',
        'account_holder_name',
        'currency',
        'current_balance',
        'is_active',
        'is_default',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ==================== العلاقات ====================

    /**
     * التحويلات الصادرة من هذه المحفظة
     */
    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(TransferredFund::class, 'from_wallet_id', 'id');
    }

    /**
     * التحويلات الواردة إلى هذه المحفظة
     */
    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(TransferredFund::class, 'to_wallet_id', 'id');
    }

    /**
     * الموظف الذي أنشأ المحفظة
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // ==================== Scopes ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // ==================== Accessors ====================

    public function getFullNameAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->name_ar . ($this->branch_name ? " - {$this->branch_name}" : '');
        }
        return $this->name_en ?? $this->name_ar;
    }

    public function getFormattedBalanceAttribute(): string
    {
        return number_format($this->current_balance, 2) . ' ' . $this->currency;
    }

    // ==================== Helper Methods ====================

    /**
     * التحقق مما إذا كان يمكن سحب مبلغ معين
     */
    public function canWithdraw($amount): bool
    {
        return $this->is_active && $this->current_balance >= $amount;
    }

    /**
     * سحب مبلغ من الرصيد (بدون حفظ - يجب استدعاء save() لاحقاً)
     */
    public function withdraw($amount): self
    {
        $this->current_balance -= $amount;
        return $this;
    }

    /**
     * إيداع مبلغ في الرصيد (بدون حفظ - يجب استدعاء save() لاحقاً)
     */
    public function deposit($amount): self
    {
        $this->current_balance += $amount;
        return $this;
    }
}