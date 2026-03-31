<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permissionSlug)
    {
        $user = Auth::guard('admin')->user();

        // لو مفيش مستخدم مسجّل دخول
        if (!$user) {
            abort(403, 'غير مسموح');
        }

        // ✅ ✅ ✅ السماح للمدير العام (Super Admin) بتجاوز جميع الصلاحيات
        if ($user->is_super_admin) {
            return $next($request);
        }

        // التحقق من الصلاحية للمستخدمين العاديين
        if (!$user->hasPermission($permissionSlug)) {
            Log::warning('Permission denied', [
                'admin_id' => $user->id,
                'permission' => $permissionSlug,
                'ip' => $request->ip(),
                'url' => $request->url()
            ]);

            abort(403, 'غير مسموح بالدخول');
        }

        Log::info('Permission granted', [
            'admin_id' => $user->id,
            'permission' => $permissionSlug,
            'ip' => $request->ip(),
            'url' => $request->url()
        ]);

        return $next($request);
    }
}