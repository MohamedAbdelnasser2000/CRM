<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareNotificationsCount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            
            // مشاركة عدد الإشعارات غير المقروءة
            $unreadCount = $user->unreadNotifications()->count();
            View::share('unreadNotificationsCount', $unreadCount);
            
            // مشاركة آخر 10 إشعارات
            $notifications = $user->notifications()
                ->latest()
                ->take(10)
                ->get();
            View::share('notifications', $notifications);
        }
        
        return $next($request);
    }
}