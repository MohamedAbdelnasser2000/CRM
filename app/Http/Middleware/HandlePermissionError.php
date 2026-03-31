<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandlePermissionError
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // ✅ اعتراض استجابة 403
        if ($response->getStatusCode() === 403) {
            $requiredPermission = $request->attributes->get('required_permission');
            
            return redirect()->route('error.403', [
                'permission' => $requiredPermission,
                'url' => $request->url(),
            ]);
        }

        return $response;
    }
}