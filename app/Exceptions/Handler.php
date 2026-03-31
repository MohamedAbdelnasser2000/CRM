<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
    use Illuminate\Auth\AuthenticationException;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // ← عدّل التوجيه حسب guard المستخدم
        $guards = $exception->guards();

        // إذا طُلب guard 'admin' أو لم يُحدّد (افتراضي)
        if (empty($guards) || in_array('admin', $guards)) {
            return redirect()->guest(route('admin.login', ['locale' => app()->getLocale()]));
        }

        // وإلا (مثل guard 'web')، وجه لـ login عادي (إن وُجد)
        return redirect()->guest(route('login', ['locale' => app()->getLocale()]));
    }
    public function render($request, Throwable $e)
    {
        // ✅ اعتراض خطأ 403 وإضافة بيانات الصلاحية
        if ($e instanceof AuthorizationException) {
            $requiredPermission = $this->extractRequiredPermission($e);
            
            return redirect()->route('error.403', [
                'permission' => $requiredPermission,
                'url' => $request->url(),
            ]);
        }

        return parent::render($request, $e);
    }

    /**
     * ✅ استخراج الصلاحية المطلوبة من رسالة الخطأ
     */
    private function extractRequiredPermission(AuthorizationException $e): ?string
    {
        $message = $e->getMessage();
        
        // محاولة استخراج الصلاحية من رسالة الخطأ
        if (preg_match('/permission[:\s]+([a-zA-Z._-]+)/i', $message, $matches)) {
            return $matches[1];
        }
        
        // أو من الـ ability
        if (method_exists($e, 'ability')) {
            return $e->ability()?->name ?? null;
        }
        
        return null;
    }
}
