<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Auth\AuthenticationException;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->isMethod('POST')) {
        return null;
    }
        // تسجيل محاولة الوصول غير المصرح به
        if (!auth()->check()) {
            logger()->warning('Unauthorized access attempt', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
                'time' => now()->toDateTimeString(),
            ]);
        }

        // rate limiting للتحويلات
        if (RateLimiter::tooManyAttempts('auth-redirect:'.$request->ip(), 5)) {
            abort(429, 'Too many requests');
        }
        
        RateLimiter::hit('auth-redirect:'.$request->ip());

        if ($request->expectsJson()) {
            return null;
        }
        
        // تحقق إذا كان المسار للإدارة
        if ($request->is('admin/*') || $request->is('*/admin*')) {
            session()->flash('auth_message', 'Please login as administrator to access this page.');
            return route('admin.login', ['locale' => app()->getLocale()]);
        }
        
        session()->flash('auth_message', 'Please login to access this page.');
        return route('login', ['locale' => app()->getLocale()]);
    }

    /**
     * Handle an unauthenticated user.
     */
    protected function unauthenticated($request, array $guards)
    {
        // منع user enumeration عن طريق رسائل موحدة
        throw new AuthenticationException(
            'Unauthenticated.', $guards, $this->redirectToWithGuards($request, $guards)
        );
    }

    /**
     * Redirect with guards information.
     */
    protected function redirectToWithGuards($request, array $guards = [])
    {
        if ($request->expectsJson()) {
            return null;
        }
        
        // رسالة موحدة لجميع أنواع المستخدمين
        session()->flash('auth_message', 'Please login to access this page.');
        
        if (in_array('admin', $guards)) {
            return route('admin.login', ['locale' => app()->getLocale()]);
        }
        
        return route('login', ['locale' => app()->getLocale()]);
    }
}