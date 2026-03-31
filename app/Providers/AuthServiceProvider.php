<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Permission;
use App\Models\Admin;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate::before - أعط صلاحيات مطلقة للمدير العام
        Gate::before(function (Admin $admin, $ability) {
            if ($admin->is_super_admin) {
                return true;
            }
        });

        // التسجيل الديناميكي للبوابات (Gates) بناءً على الصلاحيات في قاعدة البيانات
        // استخدم try/catch لتجنب الأخطاء أثناء عمل migrate أو إذا كان الجدول غير موجود
        try {
            // احصل على جميع الصلاحيات من قاعدة البيانات
            Permission::with('roles')->get()->each(function ($permission) {
                // عرّف بوابة (Gate) لكل صلاحية
                Gate::define($permission->slug, function (Admin $admin) use ($permission) {
                    // تحقق مما إذا كان لدى المدير هذه الصلاحية (من خلال أي من أدواره)
                    // هذه الدالة hasPermission يجب أن تكون معرّفة في Model Admin
                    return $admin->hasPermission($permission->slug);
                });
            });
        } catch (\Exception $e) {
            // تجاهل الأخطاء إذا لم يكن جدول permissions موجوداً بعد (مثلاً أثناء عملية migration)
            // Log::error('Error loading permissions for Gates: ' . $e->getMessage());
        }
    }
}