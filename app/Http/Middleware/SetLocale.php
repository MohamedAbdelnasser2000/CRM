<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale');

        if (in_array($locale, array_keys(LaravelLocalization::getSupportedLocales()))) {
            App::setLocale($locale);
            session()->put('locale', $locale);
        } else {
            // إعادة توجيه إلى اللغة الافتراضية
            $defaultLocale = LaravelLocalization::getDefaultLocale();
            return redirect("/{$defaultLocale}/{$request->path()}");
        }

        return $next($request);
    }
}