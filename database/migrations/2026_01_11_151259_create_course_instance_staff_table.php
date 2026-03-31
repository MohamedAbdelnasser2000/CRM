<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_instance_staff', function (Blueprint $table) {
            // مفتاح رئيسي UUID لهذا الجدول (متوافق مع معايير المشروع)
            $table->uuid('id')->primary();
            
            // مفاتيح خارجية كـ UUID (مطابقة لأنواع الجداول المرجعية)
            $table->uuid('course_instance_id');
            $table->uuid('staff_id');
            
            $table->enum('role', ['main_instructor', 'assistant', 'supervisor'])
                  ->default('main_instructor');
            $table->decimal('total_hours', 6, 2)->default(0.00);
            $table->timestamps();

            // علاقات خارجية مع التأكيد على تطابق أنواع UUID
            $table->foreign('course_instance_id')
                  ->references('id')
                  ->on('course_instances')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            $table->foreign('staff_id')
                  ->references('id')
                  ->on('staff')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // فهرس مركب لتحسين الأداء (اختياري لكن موصى به)
            $table->index(['course_instance_id', 'staff_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instance_staff');
    }
};