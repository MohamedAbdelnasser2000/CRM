<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Settings;
use App\Models\Admin;

class LayoutDataComposer
{
    public function compose(View $view)
    {
        $currentUser = Auth::guard('admin')->check() ? Auth::guard('admin')->user() : null;
        
        // إذا لم يكن هناك مستخدم مسجل، لا حاجة للبيانات
        if (!$currentUser) {
            $view->with('layoutData', [
                'current_user' => null,
                'settings' => Settings::first(),
                'unread_notifications' => 0,
            ]);
            return;
        }

        // مفتاح التخزين المؤقت الفريد لكل مستخدم
        $cacheKey = "layout_data_admin_{$currentUser->id}";
        
        // جلب البيانات من التخزين المؤقت أو قاعدة البيانات
        $layoutData = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($currentUser) {
            return [
                'current_user' => $currentUser,
                'settings' => Settings::first(),
                'unread_notifications' => $currentUser->unreadNotifications()->count(),
                'user_roles' => $currentUser->roles->pluck('name')->toArray(),
                'user_permissions' => $currentUser->getRolesAndPermissions()['permissions']->pluck('slug')->toArray(),
            ];
        });

        $view->with('layoutData', $layoutData);
    }
}