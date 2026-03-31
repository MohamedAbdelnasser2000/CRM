<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Illuminate\Support\Str;

class FillAdminUuids extends Command
{
    protected $signature = 'admins:fill-uuids';
    protected $description = 'Fill UUIDs for existing admins';

    public function handle()
    {
        $admins = Admin::whereNull('uuid')->get();
        
        $this->info("Found {$admins->count()} admins without UUID");
        
        foreach ($admins as $admin) {
            $admin->uuid = Str::uuid()->toString();
            $admin->save();
            $this->line("Updated admin: {$admin->name} - {$admin->uuid}");
        }
        
        $this->info('تم ملء UUIDs لجميع المديرين بنجاح');
    }
}