<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            
            // 👇 أضف هذا السطر
            $table->uuid('created_by')->nullable();
            
            $table->timestamps();
        });

        // 👇 أضف العلاقة بعد إنشاء الجدول
        Schema::table('course_types', function (Blueprint $table) {
            $table->foreign('created_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_types');
    }
};