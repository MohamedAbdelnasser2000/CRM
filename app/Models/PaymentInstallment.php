<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class PaymentInstallment extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'financial_plan_id', 'amount', 'due_date', 'status',
        'paid_at', 'payment_method', 'transaction_id', 'notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
 
    public function getIsOverdueAttribute()
    {
        return $this->status === 'pending' && Carbon::parse($this->due_date)->isPast();
    }

    public function markAsPaid($paymentMethod = null, $transactionId = null)
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => today(),
            'payment_method' => $paymentMethod,
            'transaction_id' => $transactionId,
        ]);
    }
    // ✅ Relations
public function financialPlan()
{
    return $this->belongsTo(\App\Models\EnrollmentFinancialPlan::class, 'financial_plan_id', 'id');
}

public function transferredFund()
{
    return $this->hasOne(\App\Models\TransferredFund::class, 'payment_id', 'id');
}

// ✅ Scopes للبحث السريع
public function scopeOverdue($query)
{
    return $query->where('status', 'pending')
                ->where('due_date', '<', now()->toDateString());
}

public function scopeDueSoon($query, $days = 3)
{
    return $query->where('status', 'pending')
                ->whereBetween('due_date', [now()->toDateString(), now()->addDays($days)->toDateString()]);
}

public function scopePaid($query)
{
    return $query->where('status', 'paid');
}

// ✅ Helper: هل الخطة مدفوعة بالكامل؟
public function isPlanFullyPaid()
{
    return $this->financialPlan->installments()
        ->where('status', '!=', 'paid')
        ->exists() === false;
} 
}