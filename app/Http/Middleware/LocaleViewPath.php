<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;

class LocaleViewPath
{
    public function handle($request, Closure $next)
    {
        $locale = App::getLocale();
        $path = resource_path('views/' . $locale);

        if (is_dir($path)) {
            View::addLocation($path);
        }

        return $next($request);
    }
}
