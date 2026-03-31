<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str; // ← إضافة هذا

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean'
    ];

    // 👇 ضروري لأن id هو UUID
    protected $keyType = 'string';
    public $incrementing = false;

    // 👇 إضافة هذه الدالة
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }

    /**
     * الصلاحيات المرتبطة بهذا الدور
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permission')
                    ->withTimestamps();
    }

    /**
     * المديرين المرتبطين بهذا الدور
     */
    /**
 * المديرين المرتبطين بهذا الدور
 */
public function admins(): BelongsToMany
{
    return $this->belongsToMany(
        Admin::class,     // الموديل المرتبط
        'admin_role',     // اسم جدول الربط
        'role_id',        // ✅ المفتاح الأجنبي للدور (يأتي أولاً لأننا داخل موديل Role)
        'admin_id'        // ✅ المفتاح الأجنبي للمدير
    )
    ->withTimestamps();
}

    /**
     * التحقق مما إذا كان الدور يحتوي على صلاحية معينة
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->relationLoaded('permissions')
            ? $this->permissions->contains('slug', $permissionSlug)
            : $this->permissions()->where('slug', $permissionSlug)->exists();
    }

    /**
     * إضافة صلاحية إلى الدور
     */
    public function assignPermission($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        return $this->permissions()->syncWithoutDetaching($permission);
    }

    /**
     * إزالة صلاحية من الدور
     */
    public function removePermission($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        return $this->permissions()->detach($permission);
    }
}