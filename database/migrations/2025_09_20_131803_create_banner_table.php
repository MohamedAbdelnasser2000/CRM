<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            
            // العناوين
            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            
            // الوصف
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            
            // الصورة (النص أطول لدعم روابط أو مسارات طويلة)
            $table->text('image')->nullable(); 
            
            // زر الدعوة للعمل (CTA)
            $table->string('button_title_ar')->nullable();
            $table->string('button_title_en')->nullable();
            $table->string('button_link')->nullable();
            
            // خصائص إضافية
            $table->unsignedInteger('order')->default(0)->unique(); // ترتيب البنر (فريد وغير سالب)
            $table->boolean('is_active')->default(true);  // الحالة
            $table->timestamp('start_at')->nullable();    // بداية العرض
            $table->timestamp('end_at')->nullable();      // نهاية العرض
            
            $table->timestamps();

            // فهارس لتحسين الأداء
            $table->index(['is_active', 'start_at', 'end_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
