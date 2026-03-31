<?php

namespace App\Observers;

use App\Models\Admin;
use Illuminate\Support\Facades\Cache;

class AdminCacheObserver
{
    /**
     * تحديث التخزين المؤقت عند تعديل المستخدم
     */
    public function updated(Admin $admin)
    {
        $this->clearCache($admin);
    }

    /**
     * تحديث التخزين المؤقت عند حذف المستخدم
     */
    public function deleted(Admin $admin)
    {
        $this->clearCache($admin);
    }

    /**
     * تحديث التخزين المؤقت عند استعادة المستخدم
     */
    public function restored(Admin $admin)
    {
        $this->clearCache($admin);
    }

    /**
     * مسح التخزين المؤقت الخاص بالمستخدم
     */
    private function clearCache(Admin $admin)
    {
        $cacheKey = "layout_data_admin_{$admin->id}";
        Cache::forget($cacheKey);
    }
}