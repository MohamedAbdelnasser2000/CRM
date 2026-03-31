<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name_en',
        'name_ar',
        'date',
        'is_recurring',
        // ✅ لا نضيف is_active لأنه غير موجود في الجدول
    ];

    protected $casts = [
        'date' => 'date',
        'is_recurring' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_en;
    }

    /**
     * ✅ Scope: جلب عطلة لتاريخ معين (بدون is_active)
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date)
            ->orWhere(function ($q) use ($date) {
                $q->where('is_recurring', true)
                  ->whereDay('date', date('d', strtotime($date)))
                  ->whereMonth('date', date('m', strtotime($date)));
            });
    }

    /**
     * ✅ Scope: جلب عطلة رسمية نشطة ليوم معين (بدون is_active)
     * بما أن كل العطلات في الجدول تعتبر نشطة، نرجع أي تطابق في التاريخ
     */
    public function scopeActiveOnDate($query, $date)
    {
        return $query->whereDate('date', $date);
        // ✅ ملاحظة: لا نستخدم is_active لأنه غير موجود
        // إذا أردت فلترة العطلات في المستقبل، يمكنك إضافة حقل آخر مثل 'is_deleted' أو استخدام SoftDeletes
    }
}