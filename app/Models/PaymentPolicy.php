<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentPolicy extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'name_ar', 'name_en', 'description_ar', 'description_en',
        'policy_type', 'initial_payment_percent', 'number_of_installments',
        'scholarship_percent', 'scholarship_program_id', 'is_active' , 'is_default'
    ];

    protected $casts = [
        'initial_payment_percent' => 'decimal:2',
        'scholarship_percent' => 'decimal:2',
        'number_of_installments' => 'integer',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function scholarshipProgram(): BelongsTo
    {
        return $this->belongsTo(ScholarshipProgram::class, 'scholarship_program_id', 'id');
    }

    public function financialPlans(): HasMany
    {
        return $this->hasMany(EnrollmentFinancialPlan::class, 'policy_id', 'id');
    }

    public function scopeDefault($query) // ✅ Scope جديد
    {
        return $query->where('is_default', true);
    }
    public function leadPaymentPolicies(): HasMany
    {
        return $this->hasMany(LeadPaymentPolicy::class, 'payment_policy_id', 'id');
    }

    public function getNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_en ?? $this->name_ar;
    }

    public function getDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en ?? $this->description_ar;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUsedInLeads($query)
    {
        return $query->whereHas('leadPaymentPolicies');
    }

    public function scopeByOutcome($query, $outcome)
    {
        return $query->whereHas('leadPaymentPolicies', fn($q) => $q->where('outcome', $outcome));
    }

    public function isUsedInFinancialPlans(): bool
    {
        return $this->financialPlans()->exists();
    }

    public function isUsedInLeads(): bool
    {
        return $this->leadPaymentPolicies()->exists();
    }

    public function getLeadsCountAttribute(): int
    {
        return $this->leadPaymentPolicies()->distinct('lead_id')->count();
    }
}