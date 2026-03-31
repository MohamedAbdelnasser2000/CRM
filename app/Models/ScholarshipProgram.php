<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Scope;

class ScholarshipProgram extends Model
{
    use HasFactory;

    protected $table = 'scholarship_programs';

    protected $fillable = [
        'name_ar', 'name_en', 'code',
        'description_ar', 'description_en',
        'max_discount_percent',
        'is_active',
        'requires_documents',
        'requires_interview',
        'eligibility_criteria',
    ];

    protected $casts = [
        'eligibility_criteria' => 'array',
        'max_discount_percent' => 'decimal:2',
        'is_active' => 'boolean',
        'requires_documents' => 'boolean',
        'requires_interview' => 'boolean',
    ];

    // ✅ العلاقات
    public function applications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class, 'scholarship_program_id');
    }

    public function paymentPolicies(): HasMany
    {
        return $this->hasMany(PaymentPolicy::class, 'scholarship_program_id');
    }

    // ✅ Accessors للتعامل مع تعدد اللغات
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

    // ✅ Scopes للاستعلامات الشائعة
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRequiresDocuments($query)
    {
        return $query->where('requires_documents', true);
    }

    public function scopeRequiresInterview($query)
    {
        return $query->where('requires_interview', true);
    }

    public function scopeWithAvailableApplications($query, $leadId)
    {
        return $query->whereDoesntHave('applications', function ($q) use ($leadId) {
            $q->where('lead_id', $leadId)
              ->whereNotIn('status', ['rejected', 'withdrawn']);
        });
    }

    // ✅ Methods مساعدة
    public function isEligible(array $studentData): bool
    {
        if (!$this->is_active) return false;
        
        $criteria = $this->eligibility_criteria ?? [];
        
        // مثال: التحقق من المعدل التراكمي
        if (isset($criteria['min_gpa']) && isset($studentData['gpa'])) {
            if ($studentData['gpa'] < $criteria['min_gpa']) return false;
        }
        
        // مثال: التحقق من الدخل الشهري
        if (isset($criteria['max_monthly_income']) && isset($studentData['monthly_income'])) {
            if ($studentData['monthly_income'] > $criteria['max_monthly_income']) return false;
        }
        
        return true;
    }

    public function getMaxGrantedPercent(): float
    {
        return min($this->max_discount_percent, 100.00);
    }
}