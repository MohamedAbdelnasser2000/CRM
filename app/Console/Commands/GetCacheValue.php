<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GetCacheValue extends Command
{
    protected $signature = 'cache:get {key}';
    protected $description = 'Get a value from cache';

    public function handle()
    {
        $key = $this->argument('key');
        
        if (Cache::has($key)) {
            $value = Cache::get($key);
            $this->info("Value for key '{$key}':");
            $this->line(json_encode($value, JSON_PRETTY_PRINT));
        } else {
            $this->error("Key '{$key}' not found in cache.");
        }
        
        return 0;
    }
}