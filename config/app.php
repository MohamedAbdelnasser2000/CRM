<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;


return [

    'name' => env('APP_NAME', 'Laravel'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'asset_url' => env('ASSET_URL'),
    'timezone' => 'Africa/Cairo',
    'locale' => env('APP_LOCALE', 'ar'),
    'available_locales' => ['en', 'ar'],
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
'timezone' => env('APP_TIMEZONE', 'Africa/Cairo'),
    'maintenance' => [
        'driver' => 'file',
    ],

    'security' => [
        'max_login_attempts' => 5,
        'password_expiry_days' => 90,
        'session_timeout' => 120,
        'enable_2fa' => env('ENABLE_2FA', false), // ← تم التصحيح: غيرت لـ ENABLE_2FA
        'hsts_max_age' => 31536000,
        'content_security_policy' => true,
    ],

    'providers' => ServiceProvider::defaultProviders()->merge([
        Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider::class,
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
    ])->toArray(),

    'aliases' => Facade::defaultAliases()->merge([
    ])->toArray(),

];