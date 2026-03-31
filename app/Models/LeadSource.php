<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class LeadSource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name_ar', 'name_en',
        'description_ar', 'description_en',
        'category',
        'leads_count', 'qualified_count', 'converted_count',
        'qualification_rate', 'conversion_rate',
        'total_cost', 'cost_per_lead', 'cost_per_qualified', 'cost_per_conversion',
        'total_revenue', 'roi',
        'is_active', 'is_trackable', 'is_manual_entry_allowed',
        'created_by', 'updated_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_trackable' => 'boolean',
        'is_manual_entry_allowed' => 'boolean',
        'leads_count' => 'integer',
        'qualified_count' => 'integer',
        'converted_count' => 'integer',
        'qualification_rate' => 'decimal:2',
        'conversion_rate' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'cost_per_lead' => 'decimal:2',
        'cost_per_qualified' => 'decimal:2',
        'cost_per_conversion' => 'decimal:2',
        'total_revenue' => 'decimal:2',
        'roi' => 'decimal:2',
    ]; 

    // ✅ إعدادات UUID
    protected $keyType = 'string';
    public $incrementing = false;

    // ✅ تحويل القيم إلى UUID تلقائياً عند الإنشاء
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
            // ✅ تأكد من تحويل created_by إلى نص
            if (auth()->check()) {
                $model->created_by = (string) auth()->id();
                $model->updated_by = (string) auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = (string) auth()->id();
            }
        });
    }

    // علاقة المستخدم الذي أنشأ السجل
    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'id');
    }
    
    // علاقة المستخدم الذي عدل السجل
    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by', 'id');
    }
    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_en;
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'source_id');
    }
 
 

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTrackable($query)
    {
        return $query->where('is_trackable', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}