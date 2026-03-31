<?php

namespace App\Settings;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingRepository
{
    public static function get(string $key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $value = DB::table('settings')
                ->where('key', $key)
                ->where('is_active', true)
                ->value('value');
            
            return $value ?? $default;
        });
    }
    
    public static function set(string $key, $value): void
    {
        DB::table('settings')
            ->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'is_active' => true]
            );
        
        Cache::forget("setting_{$key}");
    }
}