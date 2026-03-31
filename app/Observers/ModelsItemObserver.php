<?php

namespace App\Observers;

use App\Models\Item as ModelsItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ModelsItemObserver
{
    protected function flushAllSouvenirsPages()
    {
        // مسح الكاش الجديد للمنتجات المنشورة
        Cache::forget('souvenirs_published_total');
        for ($i = 1; $i <= 100; $i++) {
            Cache::forget("souvenirs_published_page_{$i}");
        }

        // مسح الكاشات الأخرى (إن وُجدت)
        Cache::forget('souvenirs_all');
        Cache::forget('souvenirs_premium');

        Log::info("🧹 Cache invalidated: published_total, published_pages (1-100), souvenirs_all, souvenirs_premium");
    }

    public function created(ModelsItem $modelsItem): void
    {
        $this->flushAllSouvenirsPages();
        Cache::forget("product_{$modelsItem->id}");
        Log::info("🧹 Cache cleared for new product: product_{$modelsItem->id}");
    }

    public function updated(ModelsItem $modelsItem): void
    {
        $this->flushAllSouvenirsPages();
        Cache::forget("product_{$modelsItem->id}");
        Log::info("🧹 Cache cleared for updated product: product_{$modelsItem->id}");
    }

    public function deleted(ModelsItem $modelsItem): void
    {
        $this->flushAllSouvenirsPages();
        Cache::forget("product_{$modelsItem->id}");
        Log::info("🧹 Cache cleared for deleted product: product_{$modelsItem->id}");
    }
}