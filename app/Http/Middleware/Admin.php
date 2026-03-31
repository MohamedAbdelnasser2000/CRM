<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $key = 'admin-auth:' . $request->ip();

            if (RateLimiter::tooManyAttempts($key, 5)) {
                $retryAfter = RateLimiter::availableIn($key);

                Log::alert('Brute force attack detected on admin access', [
                    'ip' => $request->ip(),
                    'attempts' => RateLimiter::attempts($key),
                    'url' => $request->url(),
                    'user_agent' => $request->userAgent(),
                    'retry_after' => $retryAfter
                ]);

                return response()->view('errors.429', [
                    'retryAfter' => $retryAfter
                ], 429);
            }

            if (!Auth::guard('admin')->check()) {
                RateLimiter::hit($key, 300);

                Log::warning('Admin authentication failed', [
                    'ip' => $request->ip(),
                    'url' => $request->url(),
                    'user_agent' => $request->userAgent(),
                    'attempts' => RateLimiter::attempts($key)
                ]);

                return redirect()->route('admin.login')->withErrors([
                    'email' => 'يجب تسجيل الدخول للوصول إلى هذه الصفحة'
                ]);
            }

            $admin = Auth::guard('admin')->user();

            if (!$admin->is_active) {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Log::warning('Inactive admin account attempt', [
                    'admin_id' => $admin->id,
                    'admin_email' => $admin->email,
                    'ip' => $request->ip(),
                    'url' => $request->url()
                ]);

                return redirect()->route('admin.login')
                    ->with('error', 'الحساب معطل. يرجى التواصل مع المسؤول.');
            }

            // تحديث آخر نشاط كل 5 دقائق
            $lastActivity = $admin->last_login_at;
            if (!$lastActivity || Carbon::parse($lastActivity)->diffInMinutes(now()) >= 5) {
                $admin->recordLogin($request->ip()); // ✅ تم التحديث
            }

            RateLimiter::clear($key);

            return $next($request);

        } catch (\Exception $e) {
            Log::error('Error in Admin middleware: ' . $e->getMessage());
            return redirect()->route('admin.login')->withErrors([
                'email' => 'حدث خطأ أثناء التحقق من صلاحياتك'
            ]);
        }
    }
}