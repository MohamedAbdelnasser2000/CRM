<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Settings extends Model
{
    use HasFactory;

    protected $table = 'settings';

    // 👇 ضروري لأن المفتاح الأساسي هو 'key' وليس 'id'
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope للحصول على الإعدادات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope للحصول على إعدادات مجموعة معينة
     */
    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    /**
     * الحصول على قيمة الإعداد كـ boolean (للإعدادات من نوع boolean)
     */
    public function getBooleanValueAttribute(): bool
    {
        if ($this->type === 'boolean') {
            return filter_var($this->value, FILTER_VALIDATE_BOOLEAN);
        }
        return false;
    }

    /**
     * الحصول على قيمة الإعداد كـ array (إذا كانت JSON)
     */
    public function getArrayValueAttribute(): array
    {
        if (in_array($this->type, ['array', 'json']) && is_string($this->value)) {
            return json_decode($this->value, true) ?: [];
        }
        return [];
    }

    /**
     * طريقة مساعدة للحصول على القيمة حسب النوع
     */
    public function getValueByType()
    {
        return match($this->type) {
            'boolean' => $this->boolean_value,
            'array', 'json' => $this->array_value,
            default => $this->value
        };
    }

    /**
     * طريقة مساعدة للحصول على إعداد محدد
     */
    public static function get(string $key, $default = null)
    {
        $setting = self::where('key', $key)->where('is_active', true)->first();
        return $setting ? $setting->getValueByType() : $default;
    }
}