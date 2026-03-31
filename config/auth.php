<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [ 
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
            'redirect_to' => '/Adminloginpage', // ← هذا مهم!
        ],
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 30,
            'throttle' => 120,
        ],
    ],

    'password_timeout' => 900, // ← تم التصحيح: من 7200 لـ 900 ثانية (15 دقيقة)

    'rate_limiting' => [
        'max_attempts' => 5,
        'decay_minutes' => 15,
        'lockout_minutes' => 30,
    ],

    'password_requirements' => [
        'min_length' => 12,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_symbols' => true,
    ],

    '2fa' => [
        'enabled' => env('ENABLE_2FA', false), // ← تم التصحيح: غيرت لـ ENABLE_2FA
        'timeout' => 300,
    ],

];