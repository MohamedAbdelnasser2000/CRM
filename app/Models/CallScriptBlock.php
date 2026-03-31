<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CallScriptBlock extends Model
{
    use SoftDeletes;

    protected $table = 'call_script_blocks';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $primaryKey = 'id';
    protected $fillable = [
        'call_script_id',
        'title_ar',
        'title_en',
        'content_ar',
        'content_en',
        'block_type',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    // العلاقات
    public function script()
    {
        return $this->belongsTo(CallScript::class, 'call_script_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('block_type', $type);
    }
// العلاقات
public function usages()
{
    return $this->belongsToMany(
        CallScriptUsage::class,
        'call_script_usages',
        'call_script_id',
        'id'
    )
    ->whereRaw('FIND_IN_SET(?, blocks_used_ids)', [$this->id]);
}
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeForScript($query, $scriptId)
    {
        return $query->where('call_script_id', $scriptId);
    }

    // Accessors
    public function getTitleAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getContentAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->content_ar : $this->content_en;
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'introduction' => __('المقدمة'),
            'objection' => __('الاعتراضات'),
            'closing' => __('الإغلاق'),
            'custom' => __('مخصص'),
        ];

        return $labels[$this->block_type] ?? $this->block_type;
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'introduction' => '<span class="badge bg-primary">مقدمة</span>',
            'objection' => '<span class="badge bg-warning">اعتراضات</span>',
            'closing' => '<span class="badge bg-success">إغلاق</span>',
            'custom' => '<span class="badge bg-info">مخصص</span>',
        ];

        return $badges[$this->block_type] ?? '<span class="badge bg-secondary">مخصص</span>';
    }
}