<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * عرض قائمة إشعارات الأدمن
     */
    public function index()
    {
        $notifications = Auth::guard('admin')->user()
            ->notifications()
            ->latest()
            ->paginate(20);
        
        // وضع كل الإشعارات غير المقروءة كمقروءة عند عرض الصفحة
        Auth::guard('admin')->user()->unreadNotifications->markAsRead();
        
        return view('notifications.index', compact('notifications'));
    }

    /**
     * عرض إشعار محدد
     */
    public function show($notificationId)
    {
        $notification = Auth::guard('admin')->user()
            ->notifications()
            ->where('id', $notificationId)
            ->firstOrFail();
        
        // تعليم الإشعار كمقروء
        $notification->markAsRead();
        
        // إعادة التوجيه حسب نوع الإشعار
        $redirectRoute = $notification->data['url'] ?? route('admin.profile.show');
        
        return redirect($redirectRoute);
    }

    /**
     * تحديد كل الإشعارات كمقروءة
     */
    public function markAllAsRead()
    {
        Auth::guard('admin')->user()
            ->unreadNotifications()
            ->markAsRead();
        
        return back()->with('success', '✅ تم تحديد جميع الإشعارات كمقروءة');
    }

    /**
     * حذف إشعار
     */
    public function destroy($notificationId)
    {
        Auth::guard('admin')->user()
            ->notifications()
            ->where('id', $notificationId)
            ->delete();
        
        return back()->with('success', '🗑️ تم حذف الإشعار');
    }

    /**
     * حذف جميع الإشعارات
     */
    public function destroyAll()
    {
        Auth::guard('admin')->user()
            ->notifications()
            ->delete();
        
        return back()->with('success', '🗑️ تم حذف جميع الإشعارات');
    }
}