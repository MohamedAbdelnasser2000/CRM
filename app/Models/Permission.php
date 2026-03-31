<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'module'
    ];

    // 👇 لأن الـ ID UUID
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * توليد UUID تلقائيًا قبل create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * الأدوار التي تمتلك هذه الصلاحية
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission')
                    ->withTimestamps();
    }

    /**
     * نطاق البحث بالوحدة
     */
    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }

    /**
     * نطاق البحث بالـ slug
     */
    public function scopeBySlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }

    /**
     * تنظيف الـ slug تلقائيًا
     */
    public function setSlugAttribute($value)
    {
        $slug = preg_replace('/[^a-z0-9]+/', '_', strtolower(trim($value)));
        $this->attributes['slug'] = trim($slug, '_');
    }
}
